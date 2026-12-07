<?php

declare(strict_types=1);

class Tienda
{
    private PDO $db;
    private ?string $id_tienda = null;
    private ?string $nombre_tienda = null;
    private ?string $direcc_tienda = null;
    private ?string $ciudad = null;
    private ?string $estado = null;
    private ?string $pais = null;
    private ?string $cod_postal = null;
    private ?string $terminos = null;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $sql = 'SELECT id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos
                FROM tiendas
                ORDER BY nombre_tienda ASC, id_tienda ASC';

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
        $sql = 'SELECT id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos
                FROM tiendas
                WHERE id_tienda = :id_tienda
                LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_tienda', (string) $id, PDO::PARAM_STR);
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

        $sql = 'INSERT INTO tiendas (
                    id_tienda,
                    nombre_tienda,
                    direcc_tienda,
                    ciudad,
                    estado,
                    pais,
                    cod_postal,
                    terminos
                ) VALUES (
                    :id_tienda,
                    :nombre_tienda,
                    :direcc_tienda,
                    :ciudad,
                    :estado,
                    :pais,
                    :cod_postal,
                    :terminos
                )';

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_tienda', (string) $this->id_tienda, PDO::PARAM_STR);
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
        $this->id_tienda = (string) $id;

        $sql = 'UPDATE tiendas SET
                    nombre_tienda = :nombre_tienda,
                    direcc_tienda = :direcc_tienda,
                    ciudad = :ciudad,
                    estado = :estado,
                    pais = :pais,
                    cod_postal = :cod_postal,
                    terminos = :terminos
                WHERE id_tienda = :id_tienda';

        $stmt = $this->db->prepare($sql);
        $this->bindCampos($stmt);
        $stmt->bindValue(':id_tienda', $this->id_tienda, PDO::PARAM_STR);

        return $stmt->execute();
    }

    /**
     * @param mixed $id
     */
    public function delete($id): bool
    {
        $sql = 'DELETE FROM tiendas WHERE id_tienda = :id_tienda';

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_tienda', (string) $id, PDO::PARAM_STR);

        return $stmt->execute();
    }

    /**
     * @param array<string, mixed> $datos
     * @return array<int, string>
     */
    public function validar(array $datos, bool $esCreacion = true): array
    {
        $errores = [];
        $idTienda = trim((string) ($datos['id_tienda'] ?? ''));
        $nombreTienda = trim((string) ($datos['nombre_tienda'] ?? ''));
        $direccTienda = trim((string) ($datos['direcc_tienda'] ?? ''));
        $ciudad = trim((string) ($datos['ciudad'] ?? ''));
        $estado = trim((string) ($datos['estado'] ?? ''));
        $pais = trim((string) ($datos['pais'] ?? ''));
        $codPostal = trim((string) ($datos['cod_postal'] ?? ''));
        $terminos = trim((string) ($datos['terminos'] ?? ''));

        if ($esCreacion) {
            if ($idTienda === '') {
                $errores[] = 'El ID de la tienda es obligatorio.';
            } elseif (mb_strlen($idTienda) > 4) {
                $errores[] = 'El ID de la tienda puede tener máximo 4 caracteres.';
            }
        }

        if ($nombreTienda === '') {
            $errores[] = 'El nombre de la tienda no puede estar vacío.';
        } elseif (mb_strlen($nombreTienda) > 40) {
            $errores[] = 'El nombre de la tienda puede tener máximo 40 caracteres.';
        }

        if (mb_strlen($direccTienda) > 40) {
            $errores[] = 'La dirección puede tener máximo 40 caracteres.';
        }
        if (mb_strlen($ciudad) > 20) {
            $errores[] = 'La ciudad puede tener máximo 20 caracteres.';
        }
        if (mb_strlen($estado) > 2) {
            $errores[] = 'El estado puede tener máximo 2 caracteres.';
        }
        if (mb_strlen($pais) > 30) {
            $errores[] = 'El país puede tener máximo 30 caracteres.';
        }
        if (mb_strlen($codPostal) > 5) {
            $errores[] = 'El código postal puede tener máximo 5 caracteres.';
        }
        if (mb_strlen($terminos) > 12) {
            $errores[] = 'Los términos pueden tener máximo 12 caracteres.';
        }

        return $errores;
    }

    /**
     * @param array<string, mixed> $datos
     */
    private function hidratar(array $datos): void
    {
        $campos = [
            'id_tienda',
            'nombre_tienda',
            'direcc_tienda',
            'ciudad',
            'estado',
            'pais',
            'cod_postal',
            'terminos',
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
        $campos = [
            'nombre_tienda',
            'direcc_tienda',
            'ciudad',
            'estado',
            'pais',
            'cod_postal',
            'terminos',
        ];

        foreach ($campos as $campo) {
            $valor = $this->{$campo};
            if ($valor === null) {
                $stmt->bindValue(':' . $campo, null, PDO::PARAM_NULL);
            } else {
                $stmt->bindValue(':' . $campo, $valor, PDO::PARAM_STR);
            }
        }
    }
}