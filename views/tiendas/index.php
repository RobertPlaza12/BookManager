<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$database = new Database();
$db = $database->getConnection();
$tiendaModel = new Tienda($db);
$tiendas = $tiendaModel->getAll();

$msg = $_GET['msg'] ?? '';
?>

<h2 class="mb-4"><i class="bi bi-shop"></i> Gestión de Tiendas</h2>

<?php if ($msg === 'creado'): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle"></i> Tienda creada correctamente.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php elseif ($msg === 'editado'): ?>
    <div class="alert alert-info alert-dismissible fade show">
        <i class="bi bi-pencil-square"></i> Tienda actualizada correctamente.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php elseif ($msg === 'eliminado'): ?>
    <div class="alert alert-warning alert-dismissible fade show">
        <i class="bi bi-trash"></i> Tienda eliminada correctamente.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php elseif ($msg === 'error'): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-triangle"></i> Ocurrió un error al procesar la solicitud.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center bg-white">
        <span><i class="bi bi-list-ul"></i> Listado de Tiendas (<?= count($tiendas) ?>)</span>
        <a href="crear.php" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> Nueva Tienda
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Dirección</th>
                        <th>Ciudad</th>
                        <th>Estado</th>
                        <th>País</th>
                        <th>CP</th>
                        <th>Términos</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($tiendas)): ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            No hay tiendas registradas.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($tiendas as $t): ?>
                        <tr>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars($t['id_tienda']) ?></span></td>
                            <td><?= htmlspecialchars($t['nombre_tienda']) ?></td>
                            <td><?= htmlspecialchars($t['direcc_tienda']) ?></td>
                            <td><?= htmlspecialchars($t['ciudad']) ?></td>
                            <td><?= htmlspecialchars($t['estado']) ?></td>
                            <td><?= htmlspecialchars($t['pais']) ?></td>
                            <td><?= htmlspecialchars($t['cod_postal']) ?></td>
                            <td><?= htmlspecialchars($t['terminos']) ?></td>
                            <td class="text-center">
                                <a href="editar.php?id=<?= urlencode($t['id_tienda']) ?>"
                                   class="btn btn-warning btn-sm" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="eliminar.php?id=<?= urlencode($t['id_tienda']) ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('¿Seguro que deseas eliminar esta tienda?');"
                                   title="Eliminar">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
