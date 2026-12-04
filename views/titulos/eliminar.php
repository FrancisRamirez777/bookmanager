<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$tituloModel = new Titulo((new Database())->getConnection());

// Con POST el id viene del formulario; con GET, de la URL (solo muestra la confirmación)
$origen = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $_GET;
$id     = is_string($origen['id'] ?? null) ? $origen['id'] : '';
$libro  = $tituloModel->getById($id);

if (!$libro) {
    header('Location: index.php?msg=noexiste');
    exit;
}

// Solo se elimina cuando el usuario confirma por POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $tituloModel->delete($id);
        header('Location: index.php?msg=eliminado');
        exit;
    } catch (PDOException $ex) {
        $error = 'No se pudo eliminar el título. Intenta de nuevo.';
    }
}

$dep   = $tituloModel->contarDependencias($id);
$total = array_sum($dep);

$titulo_pagina = 'Eliminar título';
$menu_activo   = 'titulos';
require_once __DIR__ . '/../../includes/header.php';
?>

<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>

<div class="card border-danger">
    <div class="card-body">
        <p class="fs-5">
            ¿Seguro que quieres eliminar el título
            <strong><?= e($libro['titulo']) ?></strong> (ID <?= e($libro['id_titulo']) ?>)?
        </p>

        <?php if ($total > 0): ?>
            <div class="alert alert-warning">
                <strong>Atención: esta acción borra en cascada.</strong> También se eliminarán de forma permanente:
                <ul class="mb-0 mt-2">
                    <li><?= $dep['detalles'] ?> línea(s) de detalle de venta</li>
                    <li><?= $dep['autores'] ?> relación(es) con autores</li>
                    <li><?= $dep['derechos'] ?> registro(s) de derechos</li>
                </ul>
            </div>
        <?php else: ?>
            <p class="text-muted">Este título no tiene registros relacionados.</p>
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
