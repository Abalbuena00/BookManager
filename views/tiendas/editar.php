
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

$datos = $tiendaModel->getById($id);

if (!$datos) {
    header('Location: index.php');
    exit;
}

$error = '';

$campos = [
    'nombre_tienda' => ['Nombre de la tienda', 40],
    'direcc_tienda' => ['Dirección', 40],
    'ciudad' => ['Ciudad', 15],
    'estado' => ['Estado', 2],
    'pais' => ['País', 3],
    'cod_postal' => ['Código postal', 5],
    'terminos' => ['Términos de pago', 6]
];

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach ($campos as $campo => $config) {

        $valor = $_POST[$campo] ?? '';

        $datos[$campo] = is_string($valor) ? trim($valor) : '';

        if ($datos[$campo] === '') {
            $error = 'Todos los campos son obligatorios.';
            break;
        }

        if (mb_strlen($datos[$campo]) > $config[1]) {
            $error = 'Longitud incorrecta: ' . $config[0];
            break;
        }
    }

    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) ||
        !hash_equals($_SESSION['csrf_token'], $token)) {
        $error = 'Solicitud no válida.';
    }

    if ($error === '') {

        try {

            $tiendaModel->update($id, $datos);

            $_SESSION['alerta'] = [
                'icon' => 'success',
                'title' => '¡Actualización exitosa!',
                'text' => 'Los cambios se guardaron correctamente.'
            ];

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            error_log($e->getMessage());
            $error = 'No se pudo actualizar la tienda.';
        }
    }
}

$baseUrl = '../../';
$tituloPagina = 'Editar tienda | BookManager';
$paginaActiva = 'tiendas';

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="mb-4">

    <h2 class="fw-bold">Editar tienda</h2>

    <p class="text-muted">
        Modifique la información de la tienda.
    </p>

</div>

<div class="card shadow-sm">

    <div class="card-body p-4">

        <?php if ($error !== ''): ?>

            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>

        <?php endif; ?>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        ID de la tienda
                    </label>

                    <input type="text"
                           class="form-control"
                           value="<?= htmlspecialchars($id) ?>"
                           readonly>

                </div>

                <?php foreach ($campos as $campo => $config): ?>

                    <div class="col-md-6 mb-3">

                        <label class="form-label"
                               for="<?= $campo ?>">
                            <?= $config[0] ?>
                        </label>

                        <input type="text"
                               class="form-control"
                               id="<?= $campo ?>"
                               name="<?= $campo ?>"
                               maxlength="<?= $config[1] ?>"
                               value="<?= htmlspecialchars($datos[$campo] ?? '') ?>"
                               required>

                    </div>

                <?php endforeach; ?>

            </div>

            <hr>

            <button type="submit" class="btn btn-primary">
                Guardar cambios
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
