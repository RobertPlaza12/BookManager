<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$base = "/bookmanager";
$script = $_SERVER['SCRIPT_NAME']; // ruta actual
$activeTiendas = strpos($script, '/tiendas/') !== false;
$activeTitulos = strpos($script, '/titulos/') !== false;
$activeInicio  = !$activeTiendas && !$activeTitulos;

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>BookManager - Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { background:#f5f6fa; }
        .sidebar {
            min-height: 100vh;
            background: #1f2937;
        }
        .sidebar .nav-link {
            color:#cbd5e1;
            padding:.7rem 1rem;
            border-radius:.4rem;
            margin-bottom: .25rem;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background:#2563eb;
            color:#fff;
        }
        .sidebar .brand {
            color:#fff;
            font-weight:700;
            font-size:1.2rem;
            padding:1rem;
            display:block;
            text-decoration:none;
            border-bottom:1px solid #374151;
        }
        .main-content { padding:2rem; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <nav class="col-md-2 d-none d-md-block sidebar p-3">
            <a href="<?= $base ?>/index.php" class="brand">
                BookManager
            </a>
            <ul class="nav flex-column mt-3">
                <li class="nav-item">
                    <a class="nav-link <?= $activeInicio ? 'active' : '' ?>" href="<?= $base ?>/index.php">
                        <i class="bi bi-house-door"></i> Inicio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activeTiendas ? 'active' : '' ?>" href="<?= $base ?>/views/tiendas/index.php">
                        <i class="bi bi-shop"></i> Tiendas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activeTitulos ? 'active' : '' ?>" href="<?= $base ?>/views/titulos/index.php">
                        <i class="bi bi-journal-text"></i> Títulos
                    </a>
                </li>
            </ul>
        </nav>

        <main class="col-md-10 ms-sm-auto main-content">
