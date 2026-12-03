
<?php

session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$database = new Database();
$db = $database->getConnection();

$tiendaModel = new Tienda($db);

$id = $_GET['id'] ?? '';

if (!is_string($id) || $id === '') {
    header('Location: index.php');
    exit;
}

$tienda = $tiendaModel->getById($id);

if (!$tienda) {
    header('Location: index.php');
    exit;
}

$error = '';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) ||
        !hash_equals($_SESSION['csrf_token'], $token)) {

        $error = 'Solicitud no válida.';

    } else {

        try {

            if ($tiendaModel->delete($id)) {

                $_SESSION['alerta'] = [
                    'icon' => 'success',
                    'title' => '¡Eliminación exitosa!',
                    'text' => 'La tienda se ha eliminado correctamente.'
                ];

                header('Location: index.php');
                exit;

            } else {

                $error = 'No se puede eliminar la tienda. Tiene registros asociados o ya no existe.';
            }

        } catch (PDOException $e) {

            error_log($e->getMessage());
            $error = 'Ocurrió un error al eliminar la tienda.';
        }
    }
}

$baseUrl = '../../';
$tituloPagina = 'Eliminar tienda | BookManager';
$paginaActiva = 'tiendas';

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="mb-4">

    <h2 class="fw-bold">Eliminar tienda</h2>

    <p class="text-muted">
        Confirme la eliminación del registro.
    </p>

</div>

<div class="card shadow-sm">

    <div class="card-body p-4">

        <?php if ($error !== ''): ?>

            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>

        <?php endif; ?>

        <div class="alert alert-warning">

            <h5>¿Está seguro de eliminar esta tienda?</h5>

            <p class="mb-0">
                Esta acción no se puede deshacer.
            </p>

        </div>

        <p>
            <strong>ID:</strong>
            <?= htmlspecialchars($tienda['id_tienda']) ?>
        </p>

        <p>
            <strong>Nombre:</strong>
            <?= htmlspecialchars($tienda['nombre_tienda']) ?>
        </p>

        <p>
            <strong>Dirección:</strong>
            <?= htmlspecialchars($tienda['direcc_tienda']) ?>
        </p>

        <p>
            <strong>Ciudad:</strong>
            <?= htmlspecialchars($tienda['ciudad']) ?>
        </p>

        <hr>

        <form method="POST">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <button type="submit" class="btn btn-danger">
                Confirmar eliminación
            </button>

            <a href="index.php" class="btn btn-secondary">
                Cancelar
            </a>

        </form>

    </div>

</div>

<?php
require_once __DIR__ . '/../../includes/footer.php';
?>
