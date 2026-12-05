<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$database = new Database();
$db = $database->getConnection();
$tiendaModel = new Tienda($db);

$error = '';
$datos = [
    'id_tienda'      => '',
    'nombre_tienda'  => '',
    'direcc_tienda'  => '',
    'ciudad'         => '',
    'estado'         => '',
    'pais'           => 'USA',
    'cod_postal'     => '',
    'terminos'       => 'Net 30',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = array_map('trim', $_POST);
    try {
        $tiendaModel->create($datos);
        header("Location: index.php?msg=creado");
        exit;
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<h2 class="mb-4"><i class="bi bi-plus-circle"></i> Nueva Tienda</h2>

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="index.php">Tiendas</a></li>
    <li class="breadcrumb-item active">Crear</li>
  </ol>
</nav>

<?php if ($error): ?>
    <div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="crear.php" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">ID Tienda *</label>
                <input type="text" name="id_tienda" class="form-control"
                       value="<?= htmlspecialchars($datos['id_tienda']) ?>" maxlength="4" required>
                <small class="text-muted">Máx. 4 caracteres</small>
            </div>
            <div class="col-md-9">
                <label class="form-label">Nombre de la tienda *</label>
                <input type="text" name="nombre_tienda" class="form-control"
                       value="<?= htmlspecialchars($datos['nombre_tienda']) ?>" maxlength="40" required>
            </div>

            <div class="col-md-12">
                <label class="form-label">Dirección</label>
                <input type="text" name="direcc_tienda" class="form-control"
                       value="<?= htmlspecialchars($datos['direcc_tienda']) ?>" maxlength="40">
            </div>

            <div class="col-md-4">
                <label class="form-label">Ciudad</label>
                <input type="text" name="ciudad" class="form-control"
                       value="<?= htmlspecialchars($datos['ciudad']) ?>" maxlength="15">
            </div>
            <div class="col-md-2">
                <label class="form-label">Estado</label>
                <input type="text" name="estado" class="form-control"
                       value="<?= htmlspecialchars($datos['estado']) ?>" maxlength="2">
            </div>
            <div class="col-md-2">
                <label class="form-label">País</label>
                <input type="text" name="pais" class="form-control"
                       value="<?= htmlspecialchars($datos['pais']) ?>" maxlength="3">
            </div>
            <div class="col-md-2">
                <label class="form-label">Código Postal</label>
                <input type="text" name="cod_postal" class="form-control"
                       value="<?= htmlspecialchars($datos['cod_postal']) ?>" maxlength="5">
            </div>
            <div class="col-md-2">
                <label class="form-label">Términos</label>
                <select name="terminos" class="form-select">
                    <option value="Net 30" <?= $datos['terminos']==='Net 30'?'selected':'' ?>>Net 30</option>
                    <option value="Net 60" <?= $datos['terminos']==='Net 60'?'selected':'' ?>>Net 60</option>
                </select>
            </div>

            <div class="col-12 mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Guardar
                </button>
                <a href="index.php" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
