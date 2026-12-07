<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$idParam = trim((string) ($_GET['id'] ?? $_POST['id_titulo'] ?? ''));
if ($idParam === '') {
    header('Location: index.php?status=error&msg=' . urlencode('ID de título no especificado.'));
    exit;
}

$database = new Database();
$db = $database->getConnection();
$tituloModel = new Titulo($db);
$tituloActual = $tituloModel->getById($idParam);

if ($tituloActual === null) {
    header('Location: index.php?status=error&msg=' . urlencode('El título solicitado no existe.'));
    exit;
}

$publicadores = $tituloModel->getPublicadores();
$fechaFormateada = '';
if (!empty($tituloActual['fecha_pub'])) {
    $fechaFormateada = substr((string) $tituloActual['fecha_pub'], 0, 10);
}

$errors = [];
$formData = [
    'id_titulo' => (string) $tituloActual['id_titulo'],
    'titulo' => (string) ($tituloActual['titulo'] ?? ''),
    'tipo' => (string) ($tituloActual['tipo'] ?? ''),
    'id_pub' => (string) ($tituloActual['id_pub'] ?? ''),
    'precio' => (string) ($tituloActual['precio'] ?? ''),
    'avance' => (string) ($tituloActual['avance'] ?? ''),
    'total_ventas' => (string) ($tituloActual['total_ventas'] ?? ''),
    'notas' => (string) ($tituloActual['notas'] ?? ''),
    'fecha_pub' => $fechaFormateada,
    'contrato' => (string) ($tituloActual['contrato'] ?? '0'),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($formData as $key => $_) {
        if ($key !== 'id_titulo') {
            $formData[$key] = trim((string) ($_POST[$key] ?? ''));
        }
    }

    $errors = $tituloModel->validar($_POST, false);

    if ($errors === []) {
        try {
            if ($tituloModel->update($formData['id_titulo'], $_POST)) {
                header('Location: index.php?status=success&msg=' . urlencode('Título actualizado correctamente.'));
                exit;
            }
            $errors[] = 'No se pudo actualizar el título.';
        } catch (PDOException $e) {
            $errors[] = 'Error en base de datos al actualizar el título.';
        }
    }
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Editar Título</h1>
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
                        <label for="id_titulo" class="form-label">ID Título</label>
                        <input type="text" id="id_titulo" name="id_titulo" class="form-control" readonly
                               value="<?= htmlspecialchars($formData['id_titulo'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="col-md-5">
                        <label for="titulo" class="form-label">Título *</label>
                        <input type="text" id="titulo" name="titulo" class="form-control" maxlength="80" required
                               value="<?= htmlspecialchars($formData['titulo'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="id_pub" class="form-label">Editorial (Publicador)</label>
                        <select id="id_pub" name="id_pub" class="form-select">
                            <option value="">-- Seleccionar editorial --</option>
                            <?php foreach ($publicadores as $pub): ?>
                                <?php $pubId = (string) $pub['id_pub']; ?>
                                <option value="<?= htmlspecialchars($pubId, ENT_QUOTES, 'UTF-8') ?>"
                                    <?= $formData['id_pub'] === $pubId ? 'selected' : '' ?>>
                                    <?= htmlspecialchars((string) ($pub['nombre_pub'] ?? $pubId), ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="tipo" class="form-label">Tipo / Género</label>
                        <input type="text" id="tipo" name="tipo" class="form-control" maxlength="12"
                               value="<?= htmlspecialchars($formData['tipo'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="col-md-3">
                        <label for="precio" class="form-label">Precio</label>
                        <input type="number" step="0.01" min="0" id="precio" name="precio" class="form-control"
                               value="<?= htmlspecialchars($formData['precio'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="col-md-3">
                        <label for="avance" class="form-label">Avance</label>
                        <input type="number" step="0.01" min="0" id="avance" name="avance" class="form-control"
                               value="<?= htmlspecialchars($formData['avance'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="col-md-3">
                        <label for="total_ventas" class="form-label">Total de ventas</label>
                        <input type="number" min="0" id="total_ventas" name="total_ventas" class="form-control"
                               value="<?= htmlspecialchars($formData['total_ventas'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="fecha_pub" class="form-label">Fecha de publicación</label>
                        <input type="date" id="fecha_pub" name="fecha_pub" class="form-control"
                               value="<?= htmlspecialchars($formData['fecha_pub'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="contrato" class="form-label">Contrato</label>
                        <select id="contrato" name="contrato" class="form-select">
                            <option value="0" <?= $formData['contrato'] !== '1' ? 'selected' : '' ?>>No</option>
                            <option value="1" <?= $formData['contrato'] === '1' ? 'selected' : '' ?>>Sí</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label for="notas" class="form-label">Notas</label>
                        <textarea id="notas" name="notas" rows="2" class="form-control" maxlength="200"><?= htmlspecialchars($formData['notas'], ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>
                </div>
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Actualizar título</button>
                    <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/../../includes/footer.php';
?>