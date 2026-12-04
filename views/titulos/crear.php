<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$tituloModel = new Titulo((new Database())->getConnection());

$datos = array_fill_keys(Titulo::CAMPOS, '');
$datos['tipo']      = 'business';
$datos['contrato']  = '1';
$datos['fecha_pub'] = date('Y-m-d');
$errores = [];

// El POST se procesa antes de imprimir HTML para poder redirigir
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos   = Titulo::limpiar($_POST);
    $errores = $tituloModel->validar($datos, true);

    if (!$errores) {
        try {
            $tituloModel->create($datos);
            header('Location: index.php?msg=creado');
            exit;
        } catch (PDOException $ex) {
            $errores['general'] = 'No se pudo guardar el título. Intenta de nuevo.';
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
    'id_titulo'    => ['ID de título', 'text', 'maxlength="6"'],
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

$titulo_pagina = 'Nuevo título';
$menu_activo   = 'titulos';
require_once __DIR__ . '/../../includes/header.php';
?>

<?php if (isset($errores['general'])): ?>
    <div class="alert alert-danger"><?= e($errores['general']) ?></div>
<?php endif; ?>

<form method="post" novalidate>
    <div class="card">
        <div class="card-body">
            <div class="row">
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
            <button type="submit" class="btn btn-primary">Guardar título</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </div>
</form>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
