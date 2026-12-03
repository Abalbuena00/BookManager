
<?php

session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$database = new Database();
$db = $database->getConnection();

$tituloModel = new Titulo($db);
$titulos = $tituloModel->getAll();

$baseUrl = '../../';
$tituloPagina = 'Títulos | BookManager';
$paginaActiva = 'titulos';

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold">Títulos</h2>

        <p class="text-muted mb-0">
            Gestiona el inventario de libros.
        </p>
    </div>

    <a href="crear.php" class="btn btn-primary">
        + Nuevo libro
    </a>

</div>

<div class="card shadow-sm">

    <div class="card-body">

        <h5 class="mb-3">Listado de libros</h5>

        <div class="table-responsive">

            <table class="table table-hover">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Tipo</th>
                        <th>Editorial</th>
                        <th>Precio</th>
                        <th>Ventas</th>
                        <th>Fecha publicación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($titulos as $libro): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars($libro['id_titulo']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($libro['titulo']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($libro['tipo']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $libro['nombre_pub'] ?? 'Sin editorial'
                                ) ?>
                            </td>

                            <td>
                                <?= $libro['precio'] !== null
                                    ? number_format($libro['precio'], 2)
                                    : 'Sin precio' ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $libro['total_ventas'] ?? 'N/D'
                                ) ?>
                            </td>

                            <td>
                                <?= date(
                                    'd/m/Y',
                                    strtotime($libro['fecha_pub'])
                                ) ?>
                            </td>

                            <td class="text-nowrap">

                                <a href="editar.php?id=<?= urlencode($libro['id_titulo']) ?>"
                                   class="btn btn-warning btn-sm">
                                    Editar
                                </a>

                                <a href="eliminar.php?id=<?= urlencode($libro['id_titulo']) ?>"
                                   class="btn btn-danger btn-sm">
                                    Eliminar
                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php
require_once __DIR__ . '/../../includes/footer.php';
?>
