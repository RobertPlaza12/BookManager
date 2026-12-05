<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$database = new Database();
$db = $database->getConnection();
$tituloModel = new Titulo($db);
$titulos = $tituloModel->getAll();

$msg = $_GET['msg'] ?? '';
?>

<h2 class="mb-4"><i class="bi bi-journal-text"></i> Gestión de Títulos</h2>

<?php if ($msg === 'creado'): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle"></i> Título creado correctamente.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php elseif ($msg === 'editado'): ?>
    <div class="alert alert-info alert-dismissible fade show">
        <i class="bi bi-pencil-square"></i> Título actualizado correctamente.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php elseif ($msg === 'eliminado'): ?>
    <div class="alert alert-warning alert-dismissible fade show">
        <i class="bi bi-trash"></i> Título eliminado correctamente.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php elseif ($msg === 'error'): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-triangle"></i> No se pudo completar la operación.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center bg-white">
        <span><i class="bi bi-list-ul"></i> Listado de Títulos (<?= count($titulos) ?>)</span>
        <a href="crear.php" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> Nuevo Título
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Tipo</th>
                        <th>Editorial</th>
                        <th class="text-end">Precio</th>
                        <th class="text-end">Ventas</th>
                        <th class="text-center">Contrato</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($titulos)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            No hay títulos registrados.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($titulos as $t): ?>
                        <tr>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars($t['id_titulo']) ?></span></td>
                            <td><?= htmlspecialchars($t['titulo']) ?></td>
                            <td><span class="badge bg-info text-dark"><?= htmlspecialchars($t['tipo']) ?></span></td>
                            <td><?= htmlspecialchars($t['nombre_pub'] ?? '—') ?></td>
                            <td class="text-end">
                                <?= $t['precio'] !== null ? '$' . number_format((float)$t['precio'], 2) : '—' ?>
                            </td>
                            <td class="text-end"><?= $t['total_ventas'] !== null ? number_format((int)$t['total_ventas']) : '—' ?></td>
                            <td class="text-center">
                                <?php if ($t['contrato'] === '1'): ?>
                                    <span class="badge bg-success"><i class="bi bi-check-lg"></i></span>
                                <?php else: ?>
                                    <span class="badge bg-secondary"><i class="bi bi-x-lg"></i></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="editar.php?id=<?= urlencode($t['id_titulo']) ?>"
                                   class="btn btn-warning btn-sm" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="eliminar.php?id=<?= urlencode($t['id_titulo']) ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('¿Seguro que deseas eliminar este título?');"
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
