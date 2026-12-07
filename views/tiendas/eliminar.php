<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$idParam = trim((string) ($_GET['id'] ?? $_POST['id_tienda'] ?? ''));
if ($idParam === '') {
    header('Location: index.php?status=error&msg=' . urlencode('ID de tienda no especificado.'));
    exit;
}

$database = new Database();
$db = $database->getConnection();
$tiendaModel = new Tienda($db);
$tienda = $tiendaModel->getById($idParam);

if ($tienda === null) {
    header('Location: index.php?status=error&msg=' . urlencode('La tienda solicitada no existe.'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['confirmar']) || $_POST['confirmar'] !== '1') {
        header('Location: index.php');
        exit;
    }

    try {
        if ($tiendaModel->delete($idParam)) {
            header('Location: index.php?status=success&msg=' . urlencode('Tienda eliminada correctamente.'));
            exit;
        }
        $error = 'No se pudo eliminar la tienda.';
    } catch (PDOException $e) {
        $error = 'No se puede eliminar la tienda porque tiene registros relacionados (por ejemplo, ventas).';
    }
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Eliminar Tienda</h1>
        <a href="index.php" class="btn btn-secondary">Volver al listado</a>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <div class="card shadow-sm border-danger">
        <div class="card-body">
            <p class="mb-3">¿Confirmas que deseas eliminar la siguiente tienda?</p>
            <dl class="row mb-4">
                <dt class="col-sm-3">ID</dt>
                <dd class="col-sm-9"><?= htmlspecialchars((string) $tienda['id_tienda'], ENT_QUOTES, 'UTF-8') ?></dd>

                <dt class="col-sm-3">Nombre</dt>
                <dd class="col-sm-9"><?= htmlspecialchars((string) ($tienda['nombre_tienda'] ?? ''), ENT_QUOTES, 'UTF-8') ?></dd>

                <dt class="col-sm-3">Ciudad / País</dt>
                <dd class="col-sm-9">
                    <?= htmlspecialchars((string) ($tienda['ciudad'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                    <?= !empty($tienda['pais']) ? ' - ' . htmlspecialchars((string) $tienda['pais'], ENT_QUOTES, 'UTF-8') : '' ?>
                </dd>
            </dl>

            <form method="post" action="" class="d-flex gap-2">
                <input type="hidden" name="id_tienda" value="<?= htmlspecialchars((string) $tienda['id_tienda'], ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit" name="confirmar" value="1" class="btn btn-danger">Sí, eliminar</button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/../../includes/footer.php';
?>