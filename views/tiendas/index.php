<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$tiendaModel = new Tienda((new Database())->getConnection());
$tiendas     = $tiendaModel->getAll();

// Mensajes tras crear, editar o eliminar (solo se aceptan claves conocidas)
$mensajes = [
    'creada'    => ['success', 'Tienda creada correctamente.'],
    'editada'   => ['success', 'Tienda actualizada correctamente.'],
    'eliminada' => ['success', 'Tienda eliminada correctamente.'],
    'noexiste'  => ['danger',  'La tienda solicitada no existe.'],
];
$msg = is_string($_GET['msg'] ?? null) ? $_GET['msg'] : '';

$titulo_pagina = 'Tiendas';
$menu_activo   = 'tiendas';
require_once __DIR__ . '/../../includes/header.php';
?>

<?php if (isset($mensajes[$msg])): ?>
    <div class="alert alert-<?= $mensajes[$msg][0] ?>"><?= e($mensajes[$msg][1]) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><?= count($tiendas) ?> tienda(s) registrada(s)</span>
        <a href="crear.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Nueva tienda</a>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-striped table-hover mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Dirección</th>
                    <th>Ciudad</th>
                    <th>Estado</th>
                    <th>País</th>
                    <th>C.P.</th>
                    <th>Términos</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$tiendas): ?>
                    <tr><td colspan="9" class="text-center text-muted py-4">No hay tiendas. Agrega la primera con "Nueva tienda".</td></tr>
                <?php endif; ?>
                <?php foreach ($tiendas as $t): ?>
                    <tr>
                        <td><?= e($t['id_tienda']) ?></td>
                        <td><?= e($t['nombre_tienda']) ?></td>
                        <td><?= e($t['direcc_tienda']) ?></td>
                        <td><?= e($t['ciudad']) ?></td>
                        <td><?= e($t['estado']) ?></td>
                        <td><?= e($t['pais']) ?></td>
                        <td><?= e($t['cod_postal']) ?></td>
                        <td><?= e($t['terminos']) ?></td>
                        <td class="text-end text-nowrap">
                            <a href="editar.php?id=<?= urlencode($t['id_tienda']) ?>" class="btn btn-sm btn-outline-primary" title="Editar"><i class="bi bi-pencil"></i></a>
                            <a href="eliminar.php?id=<?= urlencode($t['id_tienda']) ?>" class="btn btn-sm btn-outline-danger" title="Eliminar"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
