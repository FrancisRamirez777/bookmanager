<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$tituloModel = new Titulo((new Database())->getConnection());

$id     = is_string($_GET['id'] ?? null) ? $_GET['id'] : '';
$actual = $tituloModel->getById($id);

if (!$actual) {
    header('Location: index.php?msg=noexiste');
    exit;
}

// Datos precargados: la fecha se muestra sin la hora y los NULL como vacío
$datos = $actual;
$datos['fecha_pub'] = substr($actual['fecha_pub'], 0, 10);
foreach (['precio', 'avance', 'total_ventas'] as $campo) {
    $datos[$campo] = $actual[$campo] ?? '';
}
$errores = [];

// El POST se procesa antes de imprimir HTML para poder redirigir
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = Titulo::limpiar($_POST);
    $datos['id_titulo'] = $id; // el ID no se puede cambiar
    $errores = $tituloModel->validar($datos, false);

    if (!$errores) {
        try {
            $tituloModel->update($id, $datos);
            header('Location: index.php?msg=editado');
            exit;
        } catch (PDOException $ex) {
            $errores['general'] = 'No se pudo actualizar el título. Intenta de nuevo.';
        }
    }
}

// Opciones de la editorial: se cargan desde la tabla `publicadores`
$editoriales = ['' => 'Selecciona una editorial'];
foreach ($tituloModel->getPublicadores() as $p) {
    $editoriales[$p['id_pub']] = $p['nombre_pub'];
}

// Campos de texto/número: nombre => [etiqueta, tipo de input, atributos extra]
$campos = [
    'titulo'       => ['Título', 'text', 'maxlength="80"'],
    'precio'       => ['Precio ($)', 'number', 'min="0" step="0.01"'],
    'avance'       => ['Avance ($)', 'number', 'min="0" step="0.01"'],
    'total_ventas' => ['Total de ventas', 'number', 'min="0" step="1"'],
    'fecha_pub'    => ['Fecha de publicación', 'date', ''],
];
// Listas desplegables: nombre => [etiqueta, opciones]
$selects = [
    'tipo'     => ['Tipo', Titulo::TIPOS],
    'id_pub'   => ['Editorial', $editoriales],
    'contrato' => ['Contrato', ['1' => 'Con contrato', '0' => 'Sin contrato']],
];

$titulo_pagina = 'Editar título';
$menu_activo   = 'titulos';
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
                    <label for="id_titulo" class="form-label">ID de título</label>
                    <input type="text" id="id_titulo" class="form-control" value="<?= e($id) ?>" disabled>
                </div>

                <?php foreach ($campos as $nombre => [$etiqueta, $tipo, $extra]): ?>
                    <div class="col-md-6 mb-3">
                        <label for="<?= $nombre ?>" class="form-label"><?= e($etiqueta) ?></label>
                        <input type="<?= $tipo ?>" id="<?= $nombre ?>" name="<?= $nombre ?>" <?= $extra ?>
                               class="form-control <?= isset($errores[$nombre]) ? 'is-invalid' : '' ?>"
                               value="<?= e($datos[$nombre]) ?>">
                        <?php if (isset($errores[$nombre])): ?>
                            <div class="invalid-feedback"><?= e($errores[$nombre]) ?></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>

                <?php foreach ($selects as $nombre => [$etiqueta, $opciones]): ?>
                    <div class="col-md-6 mb-3">
                        <label for="<?= $nombre ?>" class="form-label"><?= e($etiqueta) ?></label>
                        <select id="<?= $nombre ?>" name="<?= $nombre ?>"
                                class="form-select <?= isset($errores[$nombre]) ? 'is-invalid' : '' ?>">
                            <?php foreach ($opciones as $valor => $texto): ?>
                                <option value="<?= e($valor) ?>" <?= (string) $datos[$nombre] === (string) $valor ? 'selected' : '' ?>><?= e($texto) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errores[$nombre])): ?>
                            <div class="invalid-feedback"><?= e($errores[$nombre]) ?></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>

                <div class="col-12 mb-3">
                    <label for="notas" class="form-label">Notas</label>
                    <textarea id="notas" name="notas" rows="3" maxlength="255"
                              class="form-control <?= isset($errores['notas']) ? 'is-invalid' : '' ?>"><?= e($datos['notas']) ?></textarea>
                    <?php if (isset($errores['notas'])): ?>
                        <div class="invalid-feedback"><?= e($errores['notas']) ?></div>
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
