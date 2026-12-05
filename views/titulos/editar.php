<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$database = new Database();
$db = $database->getConnection();
$tituloModel = new Titulo($db);

$id = $_GET['id'] ?? $_POST['id_titulo'] ?? '';
$error = '';

if (empty($id)) {
    header("Location: index.php?msg=error");
    exit;
}

$datos = $tituloModel->getById($id);
if (!$datos) {
    header("Location: index.php?msg=error");
    exit;
}

$publicadores = $tituloModel->getPublicadores();

$fechaLocal = !empty($datos['fecha_pub'])
    ? date('Y-m-d\TH:i', strtotime($datos['fecha_pub']))
    : date('Y-m-d\TH:i');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = array_map('trim', $_POST);
    try {
        $tituloModel->update($id, $datos);
        header("Location: index.php?msg=editado");
        exit;
    } catch (Exception $e) {
        $error = $e->getMessage();
        $fechaLocal = !empty($datos['fecha_pub'])
            ? date('Y-m-d\TH:i', strtotime($datos['fecha_pub']))
            : date('Y-m-d\TH:i');
    }
}
?>

<h2 class="mb-4"><i class="bi bi-pencil-square"></i> Editar Título</h2>

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="index.php">Títulos</a></li>
    <li class="breadcrumb-item active">Editar</li>
  </ol>
</nav>

<?php if ($error): ?>
    <div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="editar.php" class="row g-3">
            <input type="hidden" name="id_titulo" value="<?= htmlspecialchars($id) ?>">

            <div class="col-md-3">
                <label class="form-label">ID Título</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($id) ?>" disabled>
            </div>
            <div class="col-md-9">
                <label class="form-label">Título del libro *</label>
                <input type="text" name="titulo" class="form-control"
                       value="<?= htmlspecialchars($datos['titulo']) ?>" maxlength="60" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Tipo</label>
                <select name="tipo" class="form-select">
                    <?php foreach (['business','mod_cook','trad_cook','popular_comp','psychology','UNDECIDED'] as $op): ?>
                        <option value="<?= $op ?>" <?= $datos['tipo']===$op?'selected':'' ?>><?= $op ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Editorial (id_pub) *</label>
                <select name="id_pub" class="form-select" required>
                    <option value="">— Seleccione —</option>
                    <?php foreach ($publicadores as $p): ?>
                        <option value="<?= htmlspecialchars($p['id_pub']) ?>"
                            <?= $datos['id_pub']===$p['id_pub']?'selected':'' ?>>
                            <?= htmlspecialchars($p['id_pub']) ?> — <?= htmlspecialchars($p['nombre_pub']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Fecha de publicación *</label>
                <input type="datetime-local" name="fecha_pub" class="form-control"
                       value="<?= htmlspecialchars($fechaLocal) ?>" required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Precio ($)</label>
                <input type="number" step="0.01" min="0" name="precio" class="form-control"
                       value="<?= htmlspecialchars($datos['precio'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Avance ($)</label>
                <input type="number" step="0.01" min="0" name="avance" class="form-control"
                       value="<?= htmlspecialchars($datos['avance'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Total Ventas</label>
                <input type="number" min="0" name="total_ventas" class="form-control"
                       value="<?= htmlspecialchars($datos['total_ventas'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Contrato</label>
                <select name="contrato" class="form-select">
                    <option value="1" <?= ($datos['contrato'] ?? '1')==='1'?'selected':'' ?>>Sí (1)</option>
                    <option value="0" <?= ($datos['contrato'] ?? '1')==='0'?'selected':'' ?>>No (0)</option>
                </select>
            </div>

            <div class="col-12">
                <label class="form-label">Notas</label>
                <textarea name="notas" class="form-control" rows="3" maxlength="255"><?= htmlspecialchars($datos['notas'] ?? '') ?></textarea>
            </div>

            <div class="col-12 mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Actualizar
                </button>
                <a href="index.php" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>