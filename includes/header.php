
<?php
$baseUrl = $baseUrl ?? '';
$tituloPagina = $tituloPagina ?? 'BookManager';
$paginaActiva = $paginaActiva ?? '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($tituloPagina) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="<?= $baseUrl ?>assets/css/style.css">
</head>

<body>

<div class="dashboard">

    <aside class="sidebar">

        <h4 class="brand">BookManager</h4>

        <hr>

        <small class="menu-title">MENÚ PRINCIPAL</small>

        <nav class="nav flex-column">

            
            <a class="nav-link <?= $paginaActiva === 'inicio' ? 'active' : '' ?>"
            href="<?= $baseUrl ?>index.php">

                <i class="bi bi-house-door me-2"></i>
                Inicio

            </a>

            <a class="nav-link <?= $paginaActiva === 'tiendas' ? 'active' : '' ?>"
            href="<?= $baseUrl ?>views/tiendas/index.php">

                <i class="bi bi-shop me-2"></i>
                Tiendas

            </a>

            <a class="nav-link <?= $paginaActiva === 'titulos' ? 'active' : '' ?>"
            href="<?= $baseUrl ?>views/titulos/index.php">

                <i class="bi bi-book me-2"></i>
                Títulos

            </a>


        </nav>

    </aside>

    <main class="contenido">

        <header class="barra-superior">
            Sistema de Gestión de Librería
        </header>

        <div class="container-fluid p-4">
