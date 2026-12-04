<?php
/**
 * Cabecera común: <head>, navbar y menú lateral (AdminLTE 4 por CDN).
 * Cada página define ANTES de incluirlo:
 *   $titulo_pagina  -> texto del título de la página
 *   $menu_activo    -> 'inicio' | 'tiendas' | 'titulos'
 */
$titulo_pagina = $titulo_pagina ?? 'BookManager';
$menu_activo   = $menu_activo ?? '';

// Ruta base del proyecto (funciona en Laragon y en InfinityFree sin cambiar nada)
if (!defined('BASE_URL')) {
    $raiz = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));
    $app  = str_replace('\\', '/', realpath(__DIR__ . '/..'));
    define('BASE_URL', rtrim(substr($app, strlen($raiz)), '/'));
}

// Escapa texto para mostrarlo en HTML (evita XSS)
if (!function_exists('e')) {
    function e($valor): string
    {
        return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo_pagina) ?> | BookManager</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta3/dist/css/adminlte.min.css">
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">

    <!-- Navbar -->
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                        <i class="bi bi-list"></i>
                    </a>
                </li>
            </ul>
            <span class="navbar-text ms-auto">Sistema de Gestión de Librería</span>
        </div>
    </nav>

    <!-- Menú lateral -->
    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="<?= BASE_URL ?>/index.php" class="brand-link">
                <span class="brand-text fw-light">BookManager</span>
            </a>
        </div>
        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column" role="menu">
                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>/index.php"
                           class="nav-link <?= $menu_activo === 'inicio' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-house"></i><p>Inicio</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>/views/tiendas/index.php"
                           class="nav-link <?= $menu_activo === 'tiendas' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-shop"></i><p>Tiendas</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>/views/titulos/index.php"
                           class="nav-link <?= $menu_activo === 'titulos' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-book"></i><p>Títulos</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Contenido -->
    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <h3 class="mb-0"><?= e($titulo_pagina) ?></h3>
            </div>
        </div>
        <div class="app-content">
            <div class="container-fluid">
