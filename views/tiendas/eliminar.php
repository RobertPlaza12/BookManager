<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$database = new Database();
$db = $database->getConnection();
$tiendaModel = new Tienda($db);

$id = $_GET['id'] ?? $_POST['id_tienda'] ?? '';

if (empty($id)) {
    header("Location: index.php?msg=error");
    exit;
}

$datos = $tiendaModel->getById($id);
if (!$datos) {
    header("Location: index.php?msg=error");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $tiendaModel->delete($id);
        header("Location: index.php?msg=eliminado");
        exit;
    } catch (PDOException $e) {
        $error = "No se puede eliminar: la tienda tiene ventas registradas.";
    }
}
?>

<h2 class="mb-4"><i class="bi bi-trash"></i> Eliminar Tienda</h2>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle"></i>
            ¿Estás seguro de eliminar la siguiente tienda? Esta acción no se puede deshacer.
        </div>

        <ul class="list-group mb-3">
            <li class="list-group-item"><strong>ID:</strong> <?= htmlspecialchars($datos['id_tienda']) ?></li>
            <li class="list-group-item"><strong>Nombre:</strong> <?= htmlspecialchars($datos['nombre_tienda']) ?></li>
            <li class="list-group-item"><strong>Dirección:</strong> <?= htmlspecialchars($datos['direcc_tienda']) ?></li>
            <li class="list-group-item"><strong>Ciudad:</strong> <?= htmlspecialchars($datos['ciudad']) ?>, <?= htmlspecialchars($datos['estado']) ?></li>
            <li class="list-group-item"><strong>País:</strong> <?= htmlspecialchars($datos['pais']) ?></li>
            <li class="list-group-item"><strong>Términos:</strong> <?= htmlspecialchars($datos['terminos']) ?></li>
        </ul>

        <form method="POST" action="eliminar.php">
            <input type="hidden" name="id_tienda" value="<?= htmlspecialchars($id) ?>">
            <button type="submit" class="btn btn-danger">
                <i class="bi bi-trash"></i> Sí, eliminar
            </button>
            <a href="index.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Cancelar
            </a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>

