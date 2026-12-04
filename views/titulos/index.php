<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$tituloModel = new Titulo((new Database())->getConnection());
$titulos     = $tituloModel->getAll();

// Mensajes tras crear, editar o eliminar (solo se aceptan claves conocidas)
$mensajes = [
    'creado'    => ['success', 'Título creado correctamente.'],
    'editado'   => ['success', 'Título actualizado correctamente.'],
    'eliminado' => ['success', 'Título eliminado correctamente.'],
    'noexiste'  => ['danger',  'El título solicitado no existe.'],
];
$msg = is_string($_GET['msg'] ?? null) ? $_GET['msg'] : '';

$titulo_pagina = 'Títulos';
$menu_activo   = 'titulos';
require_once __DIR__ . '/../../includes/header.php';
?>

<?php if (isset($mensajes[$msg])): ?>
    <div class="alert alert-<?= $mensajes[$msg][0] ?>"><?= e($mensajes[$msg][1]) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><?= count($titulos) ?> título(s) registrado(s)</span>
        <a href="crear.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Nuevo título</a>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-striped table-hover mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Tipo</th>
                    <th>Editorial</th>
                    <th class="text-end">Precio</th>
                    <th class="text-end">Ventas</th>
                    <th>Publicación</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$titulos): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">No hay títulos. Agrega el primero con "Nuevo título".</td></tr>
                <?php endif; ?>
                <?php foreach ($titulos as $t): ?>
                    <tr>
                        <td><?= e($t['id_titulo']) ?></td>
                        <td><?= e($t['titulo']) ?></td>
                        <td><?= e(Titulo::TIPOS[$t['tipo']] ?? $t['tipo']) ?></td>
                        <td><?= e($t['nombre_pub']) ?></td>
                        <td class="text-end"><?= $t['precio'] === null ? '—' : '$' . number_format((float) $t['precio'], 2) ?></td>
                        <td class="text-end"><?= $t['total_ventas'] === null ? '—' : number_format((int) $t['total_ventas']) ?></td>
                        <td><?= e(substr($t['fecha_pub'], 0, 10)) ?></td>
                        <td class="text-end text-nowrap">
                            <a href="editar.php?id=<?= urlencode($t['id_titulo']) ?>" class="btn btn-sm btn-outline-primary" title="Editar"><i class="bi bi-pencil"></i></a>
                            <a href="eliminar.php?id=<?= urlencode($t['id_titulo']) ?>" class="btn btn-sm btn-outline-danger" title="Eliminar"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
