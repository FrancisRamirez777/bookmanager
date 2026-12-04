<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$tiendaModel = new Tienda((new Database())->getConnection());

// Con POST el id viene del formulario; con GET, de la URL (solo muestra la confirmación)
$origen = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $_GET;
$id     = is_string($origen['id'] ?? null) ? $origen['id'] : '';
$tienda = $tiendaModel->getById($id);

if (!$tienda) {
    header('Location: index.php?msg=noexiste');
    exit;
}

// Solo se elimina cuando el usuario confirma por POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $tiendaModel->delete($id);
        header('Location: index.php?msg=eliminada');
        exit;
    } catch (PDOException $ex) {
        $error = 'No se pudo eliminar la tienda. Intenta de nuevo.';
    }
}

$dep   = $tiendaModel->contarDependencias($id);
$total = array_sum($dep);

$titulo_pagina = 'Eliminar tienda';
$menu_activo   = 'tiendas';
require_once __DIR__ . '/../../includes/header.php';
?>

<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>

<div class="card border-danger">
    <div class="card-body">
        <p class="fs-5">
            ¿Seguro que quieres eliminar la tienda
            <strong><?= e($tienda['nombre_tienda']) ?></strong> (ID <?= e($tienda['id_tienda']) ?>)?
        </p>

        <?php if ($total > 0): ?>
            <div class="alert alert-warning">
                <strong>Atención: esta acción borra en cascada.</strong> También se eliminarán de forma permanente:
                <ul class="mb-0 mt-2">
                    <li><?= $dep['ventas'] ?> venta(s)</li>
                    <li><?= $dep['detalles'] ?> línea(s) de detalle de venta</li>
                    <li><?= $dep['descuentos'] ?> descuento(s) de esta tienda</li>
                </ul>
            </div>
        <?php else: ?>
            <p class="text-muted">Esta tienda no tiene registros relacionados.</p>
        <?php endif; ?>

        <p class="mb-0">Esta acción no se puede deshacer.</p>
    </div>
    <div class="card-footer">
        <form method="post" class="d-inline">
            <input type="hidden" name="id" value="<?= e($id) ?>">
            <button type="submit" class="btn btn-danger">Sí, eliminar</button>
        </form>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
