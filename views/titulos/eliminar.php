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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $tituloModel->delete($id);
        header("Location: index.php?msg=eliminado");
        exit;
    } catch (PDOException $e) {
        $error = "No se puede eliminar el título: " . $e->getMessage();
    }
}
?>

<h2 class="mb-4"><i class="bi bi-trash"></i> Eliminar Título</h2>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle"></i>
            ¿Estás seguro de eliminar el siguiente título? Esta acción no se puede deshacer.
        </div>

        <ul class="list-group mb-3">
            <li class="list-group-item"><strong>ID:</strong> <?= htmlspecialchars($datos['id_titulo']) ?></li>
            <li class="list-group-item"><strong>Título:</strong> <?= htmlspecialchars($datos['titulo']) ?></li>
            <li class="list-group-item"><strong>Tipo:</strong> <?= htmlspecialchars($datos['tipo']) ?></li>
            <li class="list-group-item"><strong>Editorial:</strong> <?= htmlspecialchars($datos['id_pub']) ?></li>
            <li class="list-group-item"><strong>Precio:</strong>
                <?= $datos['precio'] !== null ? '$' . number_format((float)$datos['precio'], 2) : '—' ?>
            </li>
            <li class="list-group-item"><strong>Total Ventas:</strong>
                <?= $datos['total_ventas'] !== null ? number_format((int)$datos['total_ventas']) : '—' ?>
            </li>
        </ul>

        <form method="POST" action="eliminar.php">
            <input type="hidden" name="id_titulo" value="<?= htmlspecialchars($id) ?>">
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