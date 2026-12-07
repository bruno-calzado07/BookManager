<?php

declare(strict_types=1);

$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');

if (strpos($scriptName, '/views/') !== false) {
    $baseUrl = substr($scriptName, 0, strpos($scriptName, '/views/'));
} else {
    $baseUrl = rtrim(dirname($scriptName), '/');
}

$baseUrl = ($baseUrl === '' || $baseUrl === '.') ? '' : $baseUrl;
$currentPath = $scriptName;

$isInicio = ($currentPath === $baseUrl . '/index.php' || ($baseUrl === '' && $currentPath === '/index.php'));
$isTiendas = (strpos($currentPath, '/views/tiendas/') !== false);
$isTitulos = (strpos($currentPath, '/views/titulos/') !== false);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookManager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background-color: #f8f9fa;
        }
        .sidebar {
            width: 240px;
            min-height: 100vh;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            border-radius: 0.375rem;
            padding: 0.6rem 0.9rem;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.15);
        }
    </style>
</head>
<body>
<div class="d-flex">
    <aside class="sidebar bg-dark text-white p-3 d-none d-md-flex flex-column flex-shrink-0">
        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php"
           class="d-flex align-items-center mb-4 text-white text-decoration-none">
            <span class="fs-5 fw-bold">BookManager</span>
        </a>

        <ul class="nav nav-pills flex-column gap-1 mb-auto">
            <li class="nav-item">
                <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php"
                   class="nav-link <?= $isInicio ? 'active' : '' ?>">
                    Inicio
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/views/tiendas/index.php"
                   class="nav-link <?= $isTiendas ? 'active' : '' ?>">
                    Tiendas
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/views/titulos/index.php"
                   class="nav-link <?= $isTitulos ? 'active' : '' ?>">
                    Títulos
                </a>
            </li>
        </ul>

        <hr class="border-secondary">
        <small class="text-secondary">Librería PDO &amp; Bootstrap</small>
    </aside>

    <div class="flex-grow-1 d-flex flex-column min-vh-100">
        <nav class="navbar navbar-expand-md navbar-light bg-white border-bottom px-3">
            <button class="btn btn-outline-dark d-md-none me-2" type="button"
                    data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
                Menú
            </button>
            <span class="navbar-brand mb-0 h6">Panel de Administración</span>
        </nav>

        <div class="offcanvas offcanvas-start bg-dark text-white" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
            <div class="offcanvas-header border-bottom border-secondary">
                <h5 class="offcanvas-title" id="mobileSidebarLabel">BookManager</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
            </div>
            <div class="offcanvas-body">
                <ul class="nav nav-pills flex-column gap-1">
                    <li class="nav-item">
                        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php"
                           class="nav-link text-white <?= $isInicio ? 'active' : '' ?>">
                            Inicio
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/views/tiendas/index.php"
                           class="nav-link text-white <?= $isTiendas ? 'active' : '' ?>">
                            Tiendas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/views/titulos/index.php"
                           class="nav-link text-white <?= $isTitulos ? 'active' : '' ?>">
                            Títulos
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <main class="flex-grow-1">