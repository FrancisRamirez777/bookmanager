<?php
$titulo_pagina = 'Inicio';
$menu_activo   = 'inicio';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row">
    <div class="col-md-6 mb-3">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-shop me-1"></i> Tiendas</h5>
                <p class="card-text mt-3">Administra la red de distribución: registra, edita y elimina tiendas.</p>
                <a href="<?= BASE_URL ?>/views/tiendas/index.php" class="btn btn-primary">Ver tiendas</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-book me-1"></i> Títulos</h5>
                <p class="card-text mt-3">Administra el inventario de libros y su editorial.</p>
                <a href="<?= BASE_URL ?>/views/titulos/index.php" class="btn btn-primary">Ver títulos</a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
