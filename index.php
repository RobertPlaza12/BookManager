<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/config/database.php';

$database = new Database();
$db = $database->getConnection();

$totalTiendas = $db->query("SELECT COUNT(*) FROM tiendas")->fetchColumn();
$totalTitulos = $db->query("SELECT COUNT(*) FROM titulos")->fetchColumn();
$totalAutores = $db->query("SELECT COUNT(*) FROM autores")->fetchColumn();
?>

<h2 class="mb-4"><i class="bi bi-speedometer2"></i> Panel de Control</h2>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card text-bg-primary shadow-sm">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-shop"></i> Tiendas</h5>
                <p class="display-6 mb-0"><?= $totalTiendas ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-bg-success shadow-sm">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-journal-text"></i> Títulos</h5>
                <p class="display-6 mb-0"><?= $totalTitulos ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-bg-warning shadow-sm">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-people"></i> Autores</h5>
                <p class="display-6 mb-0"><?= $totalAutores ?></p>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-2">
    <div class="col-md-6">
        <a href="<?= $base ?>/views/tiendas/index.php" class="text-decoration-none">
            <div class="card shadow-sm h-100 border-start border-primary border-4">
                <div class="card-body d-flex align-items-center">
                    <i class="bi bi-shop fs-1 text-primary me-3"></i>
                    <div>
                        <h5 class="mb-1">Gestionar Tiendas</h5>
                        <small class="text-muted">Red de distribución</small>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-6">
        <a href="<?= $base ?>/views/titulos/index.php" class="text-decoration-none">
            <div class="card shadow-sm h-100 border-start border-success border-4">
                <div class="card-body d-flex align-items-center">
                    <i class="bi bi-journal-text fs-1 text-success me-3"></i>
                    <div>
                        <h5 class="mb-1">Gestionar Títulos</h5>
                        <small class="text-muted">Inventario de libros</small>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>

<div class="alert alert-info mt-4">
    <i class="bi bi-info-circle"></i> Bienvenido al sistema de gestión de la librería.
    Usa el menú lateral para navegar entre <strong>Tiendas</strong> y <strong>Títulos</strong>.
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
