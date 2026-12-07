<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$database = new Database();
$db = $database->getConnection();
$tituloModel = new Titulo($db);
$titulos = $tituloModel->getAll();

$status = $_GET['status'] ?? '';
$msg = $_GET['msg'] ?? '';

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Títulos</h1>
        <a href="crear.php" class="btn btn-primary">+ Nuevo Título</a>
    </div>

    <?php if ($msg !== ''): ?>
        <div class="alert alert-<?= $status === 'error' ? 'danger' : 'success' ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Tipo</th>
                        <th>Editorial</th>
                        <th>Precio</th>
                        <th>Avance</th>
                        <th>Ventas</th>
                        <th>Notas</th>
                        <th>Fecha de publicación</th>
                        <th>Contrato</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($titulos) === 0): ?>
                        <tr>
                            <td colspan="11" class="text-center text-muted py-4">No hay títulos registrados.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($titulos as $titulo): ?>
                            <?php
                            $idEsc = urlencode((string) $titulo['id_titulo']);
                            $editorialTexto = !empty($titulo['nombre_pub'])
                                ? (string) $titulo['nombre_pub'] . ' (' . (string) $titulo['id_pub'] . ')'
                                : (string) ($titulo['id_pub'] ?? '—');
                            ?>
                            <tr>
                                <td><strong><?= htmlspecialchars((string) $titulo['id_titulo'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td><?= htmlspecialchars((string) ($titulo['titulo'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) ($titulo['tipo'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($editorialTexto, ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <?= $titulo['precio'] !== null && $titulo['precio'] !== ''
                                        ? '$' . number_format((float) $titulo['precio'], 2)
                                        : '—' ?>
                                </td>
                                <td>
                                    <?= $titulo['avance'] !== null && $titulo['avance'] !== ''
                                        ? '$' . number_format((float) $titulo['avance'], 2)
                                        : '—' ?>
                                </td>
                                <td><?= htmlspecialchars((string) ($titulo['total_ventas'] ?? '0'), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) ($titulo['notas'] ?? '') ?: '—', ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) ($titulo['fecha_pub'] ?? '') ?: '—', ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= (string) ($titulo['contrato'] ?? '') === '1' ? '1' : '0' ?></td>
                                <td class="text-end text-nowrap">
                                    <a href="editar.php?id=<?= $idEsc ?>" class="btn btn-sm btn-warning">Editar</a>
                                    <a href="eliminar.php?id=<?= $idEsc ?>" class="btn btn-sm btn-danger">Eliminar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/../../includes/footer.php';
?>