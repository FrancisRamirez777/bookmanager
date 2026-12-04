<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$tiendaModel = new Tienda((new Database())->getConnection());

$id     = is_string($_GET['id'] ?? null) ? $_GET['id'] : '';
$actual = $tiendaModel->getById($id);

if (!$actual) {
    header('Location: index.php?msg=noexiste');
    exit;
}

$datos   = $actual;
$errores = [];

// El POST se procesa antes de imprimir HTML para poder redirigir
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = Tienda::limpiar($_POST);
    $datos['id_tienda'] = $id; // el ID no se puede cambiar
    $errores = $tiendaModel->validar($datos, false);

    if (!$errores) {
        try {
            $tiendaModel->update($id, $datos);
            header('Location: index.php?msg=editada');
            exit;
        } catch (PDOException $ex) {
            $errores['general'] = 'No se pudo actualizar la tienda. Intenta de nuevo.';
        }
    }
}

$campos = [
    'nombre_tienda' => ['Nombre', 40],
    'direcc_tienda' => ['Dirección', 40],
    'ciudad'        => ['Ciudad', 15],
    'estado'        => ['Estado (2 letras)', 2],
    'pais'          => ['País (ej. USA)', 3],
    'cod_postal'    => ['Código postal', 5],
];

$titulo_pagina = 'Editar tienda';
$menu_activo   = 'tiendas';
require_once __DIR__ . '/../../includes/header.php';
?>

<?php if (isset($errores['general'])): ?>
    <div class="alert alert-danger"><?= e($errores['general']) ?></div>
<?php endif; ?>

<form method="post" action="editar.php?id=<?= urlencode($id) ?>" novalidate>
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="id_tienda" class="form-label">ID de tienda</label>
                    <input type="text" id="id_tienda" class="form-control" value="<?= e($id) ?>" disabled>
                </div>

                <?php foreach ($campos as $nombre => [$etiqueta, $max]): ?>
                    <div class="col-md-6 mb-3">
                        <label for="<?= $nombre ?>" class="form-label"><?= e($etiqueta) ?></label>
                        <input type="text" id="<?= $nombre ?>" name="<?= $nombre ?>" maxlength="<?= $max ?>"
                               class="form-control <?= isset($errores[$nombre]) ? 'is-invalid' : '' ?>"
                               value="<?= e($datos[$nombre]) ?>">
                        <?php if (isset($errores[$nombre])): ?>
                            <div class="invalid-feedback"><?= e($errores[$nombre]) ?></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>

                <div class="col-md-6 mb-3">
                    <label for="terminos" class="form-label">Términos de pago</label>
                    <select id="terminos" name="terminos" class="form-select <?= isset($errores['terminos']) ? 'is-invalid' : '' ?>">
                        <?php foreach (Tienda::TERMINOS as $t): ?>
                            <option value="<?= e($t) ?>" <?= $datos['terminos'] === $t ? 'selected' : '' ?>><?= e($t) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errores['terminos'])): ?>
                        <div class="invalid-feedback"><?= e($errores['terminos']) ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Guardar cambios</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </div>
</form>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
