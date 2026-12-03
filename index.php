
<?php

session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';

$database = new Database();
$db = $database->getConnection();

$tiendaModel = new Tienda($db);
$tituloModel = new Titulo($db);

$totalTiendas = $tiendaModel->countAll();
$totalLibros = $tituloModel->countAll();
$totalEditoriales = $tituloModel->countPublicadores();

$baseUrl = '';
$tituloPagina = 'Inicio | BookManager';
$paginaActiva = 'inicio';

require_once __DIR__ . '/includes/header.php';

?>

<div class="bienvenida mb-4">

    <div>
        <h2 class="fw-bold">
            Bienvenido a BookManager
        </h2>

        <p class="mb-1">
            Administra tus libros y tiendas desde un solo lugar.
        </p>

        <small>Panel de administración</small>
    </div>

    <i class="bi bi-book-half icono-bienvenida"></i>

</div>

<div class="row g-3 mb-4">

    <div class="col-md-4">

        <div class="card shadow-sm estadistica borde-azul">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>
                    <p class="text-muted mb-2">
                        Tiendas registradas
                    </p>

                    <h2 class="fw-bold mb-0">
                        <?= $totalTiendas ?>
                    </h2>
                </div>

                <div class="icono-estadistica icono-azul">
                    <i class="bi bi-shop"></i>
                </div>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card shadow-sm estadistica borde-verde">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>
                    <p class="text-muted mb-2">
                        Libros registrados
                    </p>

                    <h2 class="fw-bold mb-0">
                        <?= $totalLibros ?>
                    </h2>
                </div>

                <div class="icono-estadistica icono-verde">
                    <i class="bi bi-book"></i>
                </div>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card shadow-sm estadistica borde-morado">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>
                    <p class="text-muted mb-2">
                        Editoriales
                    </p>

                    <h2 class="fw-bold mb-0">
                        <?= $totalEditoriales ?>
                    </h2>
                </div>

                <div class="icono-estadistica icono-morado">
                    <i class="bi bi-buildings"></i>
                </div>

            </div>

        </div>

    </div>

</div>

<h4 class="fw-bold mb-3">Accesos rápidos</h4>

<div class="row g-3">

    <div class="col-md-6">

        <div class="card shadow-sm h-100">

            <div class="card-body p-4">

                <h5>
                    <i class="bi bi-shop text-primary"></i>
                    Gestión de tiendas
                </h5>

                <p class="text-muted">
                    Registra, consulta, actualiza y elimina tiendas.
                </p>

                <a href="views/tiendas/index.php"
                   class="btn btn-primary">
                    Ver tiendas
                </a>

                <a href="views/tiendas/crear.php"
                   class="btn btn-outline-primary">
                    Nueva tienda
                </a>

            </div>

        </div>

    </div>

    <div class="col-md-6">

        <div class="card shadow-sm h-100">

            <div class="card-body p-4">

                <h5>
                    <i class="bi bi-book text-success"></i>
                    Gestión de libros
                </h5>

                <p class="text-muted">
                    Administra los títulos disponibles en la librería.
                </p>

                <a href="views/titulos/index.php"
                   class="btn btn-success">
                    Ver libros
                </a>

                <a href="views/titulos/crear.php"
                   class="btn btn-outline-success">
                    Nuevo libro
                </a>

            </div>

        </div>

    </div>

</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
