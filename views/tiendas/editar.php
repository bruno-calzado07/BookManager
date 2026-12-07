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
$tiendaActual = $tiendaModel->getById($idParam);

if ($tiendaActual === null) {
    header('Location: index.php?status=error&msg=' . urlencode('La tienda solicitada no existe.'));
    exit;
}

$errors = [];
$formData = [
    'id_tienda' => (string) $tiendaActual['id_tienda'],
    'nombre_tienda' => (string) ($tiendaActual['nombre_tienda'] ?? ''),
    'direcc_tienda' => (string) ($tiendaActual['direcc_tienda'] ?? ''),
    'ciudad' => (string) ($tiendaActual['ciudad'] ?? ''),
    'estado' => (string) ($tiendaActual['estado'] ?? ''),
    'pais' => (string) ($tiendaActual['pais'] ?? ''),
    'cod_postal' => (string) ($tiendaActual['cod_postal'] ?? ''),
    'terminos' => (string) ($tiendaActual['terminos'] ?? ''),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($formData as $key => $_) {
        if ($key !== 'id_tienda') {
            $formData[$key] = trim((string) ($_POST[$key] ?? ''));
        }
    }

    $errors = $tiendaModel->validar($_POST, false);

    if ($errors === []) {
        try {
            if ($tiendaModel->update($formData['id_tienda'], $_POST)) {
                header('Location: index.php?status=success&msg=' . urlencode('Tienda actualizada correctamente.'));
                exit;
            }
            $errors[] = 'No se pudo actualizar la tienda.';
        } catch (PDOException $e) {
            $errors[] = 'Error en base de datos al actualizar la tienda.';
        }
    }
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Editar Tienda</h1>
        <a href="index.php" class="btn btn-secondary">Volver al listado</a>
    </div>

    <?php if ($errors !== []): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="post" action="">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="id_tienda" class="form-label">ID Tienda</label>
                        <input type="text" id="id_tienda" name="id_tienda" class="form-control" readonly
                               value="<?= htmlspecialchars($formData['id_tienda'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="col-md-5">
                        <label for="nombre_tienda" class="form-label">Nombre de la tienda *</label>
                        <input type="text" id="nombre_tienda" name="nombre_tienda" class="form-control" maxlength="40" required
                               value="<?= htmlspecialchars($formData['nombre_tienda'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="terminos" class="form-label">Términos</label>
                        <input type="text" id="terminos" name="terminos" class="form-control" maxlength="12"
                               value="<?= htmlspecialchars($formData['terminos'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="direcc_tienda" class="form-label">Dirección</label>
                        <input type="text" id="direcc_tienda" name="direcc_tienda" class="form-control" maxlength="40"
                               value="<?= htmlspecialchars($formData['direcc_tienda'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="col-md-3">
                        <label for="ciudad" class="form-label">Ciudad</label>
                        <input type="text" id="ciudad" name="ciudad" class="form-control" maxlength="20"
                               value="<?= htmlspecialchars($formData['ciudad'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="col-md-3">
                        <label for="estado" class="form-label">Estado</label>
                        <input type="text" id="estado" name="estado" class="form-control" maxlength="2"
                               value="<?= htmlspecialchars($formData['estado'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="pais" class="form-label">País</label>
                        <input type="text" id="pais" name="pais" class="form-control" maxlength="30"
                               value="<?= htmlspecialchars($formData['pais'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="cod_postal" class="form-label">Código postal</label>
                        <input type="text" id="cod_postal" name="cod_postal" class="form-control" maxlength="5"
                               value="<?= htmlspecialchars($formData['cod_postal'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Actualizar tienda</button>
                    <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/../../includes/footer.php';
?>