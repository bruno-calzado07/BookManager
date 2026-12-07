<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';

$database = new Database();
$db = $database->getConnection();

$tiendaModel = new Tienda($db);
$tituloModel = new Titulo($db);

$totalTiendas = count($tiendaModel->getAll());
$totalTitulos = count($tituloModel->getAll());

require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-4">
    <h1 class="h3 mb-4">Inicio</h1>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h5 card-title">Tiendas</h2>
                    <p class="display-6 fw-bold mb-2"><?= $totalTiendas ?></p>
                    <p class="text-muted mb-3">Sucursales y puntos de venta registrados en el sistema.</p>
                    <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/views/tiendas/index.php" class="btn btn-primary">
                        Ir a Tiendas
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h5 card-title">Títulos</h2>
                    <p class="display-6 fw-bold mb-2"><?= $totalTitulos ?></p>
                    <p class="text-muted mb-3">Libros y publicaciones asociados a editoriales.</p>
                    <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/views/titulos/index.php" class="btn btn-success">
                        Ir a Títulos
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>