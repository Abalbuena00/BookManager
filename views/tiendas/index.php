
<?php

session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$database = new Database();
$db = $database->getConnection();

$tiendaModel = new Tienda($db);
$tiendas = $tiendaModel->getAll();

$baseUrl = '../../';
$tituloPagina = 'Tiendas | BookManager';
$paginaActiva = 'tiendas';

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Tiendas</h2>
        <p class="text-muted mb-0">
            Gestiona las tiendas registradas.
        </p>
    </div>

    <a href="crear.php" class="btn btn-primary">
        + Nueva tienda
    </a>
</div>

<div class="card shadow-sm">

    <div class="card-body">

        <h5 class="mb-3">Listado de tiendas</h5>

        <div class="table-responsive">

            <table class="table table-hover">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Dirección</th>
                        <th>Ciudad</th>
                        <th>Estado</th>
                        <th>País</th>
                        <th>Código postal</th>
                        <th>Términos</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($tiendas as $tienda): ?>

                        <tr>
                            <td><?= htmlspecialchars($tienda['id_tienda'] ?? '') ?></td>

                            <td><?= htmlspecialchars($tienda['nombre_tienda'] ?? '') ?></td>

                            <td><?= htmlspecialchars($tienda['direcc_tienda'] ?? '') ?></td>

                            <td><?= htmlspecialchars($tienda['ciudad'] ?? '') ?></td>

                            <td><?= htmlspecialchars($tienda['estado'] ?? '') ?></td>

                            <td><?= htmlspecialchars($tienda['pais'] ?? '') ?></td>

                            <td><?= htmlspecialchars($tienda['cod_postal'] ?? '') ?></td>

                            <td><?= htmlspecialchars($tienda['terminos'] ?? '') ?></td>

                            <td class="text-nowrap">

                                <a href="editar.php?id=<?= urlencode($tienda['id_tienda']) ?>"
                                   class="btn btn-warning btn-sm">
                                    Editar
                                </a>

                                <a href="eliminar.php?id=<?= urlencode($tienda['id_tienda']) ?>"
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
