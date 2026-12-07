<?php

declare(strict_types=1);

class Titulo
{
    private PDO $db;
    private ?string $id_titulo = null;
    private ?string $titulo = null;
    private ?string $tipo = null;
    private ?string $id_pub = null;
    private ?string $precio = null;
    private ?string $avance = null;
    private ?string $total_ventas = null;
    private ?string $notas = null;
    private ?string $fecha_pub = null;
    private ?string $contrato = null;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $sql = 'SELECT t.id_titulo,
                       t.titulo,
                       t.tipo,
                       t.id_pub,
                       p.nombre_pub,
                       t.precio,
                       t.avance,
                       t.total_ventas,
                       t.notas,
                       t.fecha_pub,
                       t.contrato
                FROM titulos t
                LEFT JOIN publicadores p ON t.id_pub = p.id_pub
                ORDER BY t.titulo ASC, t.id_titulo ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * @param mixed $id
     * @return array<string, mixed>|null
     */
    public function getById($id): ?array
    {
        $sql = 'SELECT id_titulo,
                       titulo,
                       tipo,
                       id_pub,
                       precio,
                       avance,
                       total_ventas,
                       notas,
                       fecha_pub,
                       contrato
                FROM titulos
                WHERE id_titulo = :id_titulo
                LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_titulo', (string) $id, PDO::PARAM_STR);
        $stmt->execute();

        $fila = $stmt->fetch();

        return $fila !== false ? $fila : null;
    }

    /**
     * @param array<string, mixed> $datos
     */
    public function create($datos): bool
    {
        $this->hidratar($datos);

        $sql = 'INSERT INTO titulos (
                    id_titulo,
                    titulo,
                    tipo,
                    id_pub,
                    precio,
                    avance,
                    total_ventas,
                    notas,
                    fecha_pub,
                    contrato
                ) VALUES (
                    :id_titulo,
                    :titulo,
                    :tipo,
                    :id_pub,
                    :precio,
                    :avance,
                    :total_ventas,
                    :notas,
                    :fecha_pub,
                    :contrato
                )';

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_titulo', (string) $this->id_titulo, PDO::PARAM_STR);
        $this->bindCampos($stmt);

        return $stmt->execute();
    }

    /**
     * @param mixed $id
     * @param array<string, mixed> $datos
     */
    public function update($id, $datos): bool
    {
        $this->hidratar($datos);
        $this->id_titulo = (string) $id;

        $sql = 'UPDATE titulos SET
                    titulo = :titulo,
                    tipo = :tipo,
                    id_pub = :id_pub,
                    precio = :precio,
                    avance = :avance,
                    total_ventas = :total_ventas,
                    notas = :notas,
                    fecha_pub = :fecha_pub,
                    contrato = :contrato
                WHERE id_titulo = :id_titulo';

        $stmt = $this->db->prepare($sql);
        $this->bindCampos($stmt);
        $stmt->bindValue(':id_titulo', $this->id_titulo, PDO::PARAM_STR);

        return $stmt->execute();
    }

    /**
     * @param mixed $id
     */
    public function delete($id): bool
    {
        $sql = 'DELETE FROM titulos WHERE id_titulo = :id_titulo';

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_titulo', (string) $id, PDO::PARAM_STR);

        return $stmt->execute();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getPublicadores(): array
    {
        $sql = 'SELECT id_pub, nombre_pub
                FROM publicadores
                ORDER BY nombre_pub ASC, id_pub ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * @param array<string, mixed> $datos
     * @return array<int, string>
     */
    public function validar(array $datos, bool $esCreacion = true): array
    {
        $errores = [];
        $idTitulo = trim((string) ($datos['id_titulo'] ?? ''));
        $titulo = trim((string) ($datos['titulo'] ?? ''));
        $tipo = trim((string) ($datos['tipo'] ?? ''));
        $idPub = trim((string) ($datos['id_pub'] ?? ''));
        $precio = trim((string) ($datos['precio'] ?? ''));
        $avance = trim((string) ($datos['avance'] ?? ''));
        $totalVentas = trim((string) ($datos['total_ventas'] ?? ''));
        $notas = trim((string) ($datos['notas'] ?? ''));
        $contrato = trim((string) ($datos['contrato'] ?? ''));

        if ($esCreacion) {
            if ($idTitulo === '') {
                $errores[] = 'El ID del título es obligatorio.';
            } elseif (mb_strlen($idTitulo) > 6) {
                $errores[] = 'El ID del título puede tener máximo 6 caracteres.';
            }
        }

        if ($titulo === '') {
            $errores[] = 'El título es obligatorio.';
        } elseif (mb_strlen($titulo) > 80) {
            $errores[] = 'El título puede tener máximo 80 caracteres.';
        }

        if (mb_strlen($tipo) > 12) {
            $errores[] = 'El tipo puede tener máximo 12 caracteres.';
        }

        if (mb_strlen($idPub) > 4) {
            $errores[] = 'El ID del publicador puede tener máximo 4 caracteres.';
        }

        if ($precio !== '') {
            if (!is_numeric($precio)) {
                $errores[] = 'El precio debe ser un valor numérico válido.';
            } elseif ((float) $precio < 0) {
                $errores[] = 'El precio no puede ser negativo.';
            }
        }

        if ($avance !== '') {
            if (!is_numeric($avance)) {
                $errores[] = 'El avance debe ser un valor numérico válido.';
            } elseif ((float) $avance < 0) {
                $errores[] = 'El avance no puede ser negativo.';
            }
        }

        if ($totalVentas !== '') {
            if (filter_var($totalVentas, FILTER_VALIDATE_INT) === false) {
                $errores[] = 'El total de ventas debe ser un número entero válido.';
            } elseif ((int) $totalVentas < 0) {
                $errores[] = 'El total de ventas no puede ser negativo.';
            }
        }

        if (mb_strlen($notas) > 200) {
            $errores[] = 'Las notas pueden tener máximo 200 caracteres.';
        }

        if ($contrato !== '' && !in_array($contrato, ['0', '1'], true)) {
            $errores[] = 'El valor de contrato no es válido.';
        }

        return $errores;
    }

    /**
     * @param array<string, mixed> $datos
     */
    private function hidratar(array $datos): void
    {
        $campos = [
            'id_titulo',
            'titulo',
            'tipo',
            'id_pub',
            'precio',
            'avance',
            'total_ventas',
            'notas',
            'fecha_pub',
            'contrato',
        ];

        foreach ($campos as $campo) {
            if (!array_key_exists($campo, $datos) || $datos[$campo] === null) {
                $this->{$campo} = null;
                continue;
            }

            $valor = trim((string) $datos[$campo]);
            $this->{$campo} = $valor === '' ? null : $valor;
        }
    }

    private function bindCampos(PDOStatement $stmt): void
    {
        $camposTexto = [
            'titulo',
            'tipo',
            'id_pub',
            'precio',
            'avance',
            'total_ventas',
            'notas',
            'fecha_pub',
        ];

        foreach ($camposTexto as $campo) {
            $valor = $this->{$campo};
            if ($valor === null) {
                $stmt->bindValue(':' . $campo, null, PDO::PARAM_NULL);
            } else {
                $stmt->bindValue(':' . $campo, $valor, PDO::PARAM_STR);
            }
        }

        if ($this->contrato === null) {
            $stmt->bindValue(':contrato', null, PDO::PARAM_NULL);
        } else {
            $stmt->bindValue(':contrato', (int) $this->contrato, PDO::PARAM_INT);
        }
    }
}