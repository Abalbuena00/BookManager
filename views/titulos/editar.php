
<?php

session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$database = new Database();
$db = $database->getConnection();

$tituloModel = new Titulo($db);

$publicadores = $tituloModel->getPublicadores();

$error = '';

$id = $_GET['id'] ?? '';

if (!is_string($id) || $id === '') {
    header('Location: index.php');
    exit;
}

$libro = $tituloModel->getById($id);

if (!$libro) {
    header('Location: index.php');
    exit;
}

$datos = $libro;

$datos['fecha_pub'] = substr($datos['fecha_pub'], 0, 10);

$datos['contrato'] = (string) $datos['contrato'];


if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach ($datos as $campo => $valor) {

        if ($campo === 'id_titulo') {
                continue;
            }

        $entrada = $_POST[$campo] ?? '';

        $datos[$campo] = is_string($entrada)
            ? trim($entrada)
            : '';
    }

    foreach (['precio', 'avance', 'total_ventas'] as $campo) {

        if ($datos[$campo] === '') {
            $datos[$campo] = null;
        }
    }

    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) ||
        !hash_equals($_SESSION['csrf_token'], $token)) {

        $error = 'Solicitud no válida.';

    } else {

        $error = $tituloModel->validar($datos);
    }

    if ($error === '') {

        try {

            
                if ($datos['fecha_pub'] === substr($libro['fecha_pub'], 0, 10)) {
                    $datos['fecha_pub'] = $libro['fecha_pub'];
                }

                $tituloModel->update($id, $datos);

                $_SESSION['alerta'] = [
                    'icon' => 'success',
                    'title' => '¡Actualización exitosa!',
                    'text' => 'El libro se ha actualizado correctamente.'
                ];


            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            error_log($e->getMessage());
            $error = 'No se pudo actualizar el libro.';
        }
    }
}

$baseUrl = '../../';
$tituloPagina = 'Nuevo libro | BookManager';
$paginaActiva = 'titulos';

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="mb-4">
    <h2 class="fw-bold">Nuevo libro</h2>

    <p class="text-muted">
        Complete los datos para registrar un libro.
    </p>
</div>

<div class="card shadow-sm">

    <div class="card-body p-4">

        <form method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <div class="row">

                <div class="col-md-3 mb-3">

                    <label class="form-label">ID del libro</label>

                    <input type="text"
                           name="id_titulo"
                           class="form-control"
                           maxlength="6"
                           value="<?= htmlspecialchars($datos['id_titulo']) ?>"
                           readonly>

                </div>

                <div class="col-md-9 mb-3">

                    <label class="form-label">Título</label>

                    <input type="text"
                           name="titulo"
                           class="form-control"
                           maxlength="60"
                           value="<?= htmlspecialchars($datos['titulo']) ?>"
                           required>

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">Tipo</label>

                    <input type="text"
                           name="tipo"
                           class="form-control"
                           maxlength="15"
                           value="<?= htmlspecialchars($datos['tipo']) ?>"
                           required>

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">Editorial</label>

                    <select name="id_pub" class="form-select" required>

                        <option value="">
                            Seleccione una editorial
                        </option>

                        <?php foreach ($publicadores as $pub): ?>

                            <option value="<?= htmlspecialchars($pub['id_pub']) ?>"
                                <?= $datos['id_pub'] === $pub['id_pub']
                                    ? 'selected' : '' ?>>

                                <?= htmlspecialchars($pub['nombre_pub']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div class="col-md-4 mb-3">

                    <label class="form-label">Precio</label>

                    <input type="number"
                           name="precio"
                           class="form-control"
                           min="0"
                           step="0.01"
                           value="<?= htmlspecialchars($datos['precio'] ?? '') ?>">

                </div>

                <div class="col-md-4 mb-3">

                    <label class="form-label">Avance</label>

                    <input type="number"
                           name="avance"
                           class="form-control"
                           min="0"
                           step="0.01"
                           value="<?= htmlspecialchars($datos['avance'] ?? '') ?>">

                </div>

                <div class="col-md-4 mb-3">

                    <label class="form-label">Total de ventas</label>

                    <input type="number"
                           name="total_ventas"
                           class="form-control"
                           min="0"
                           step="1"
                           value="<?= htmlspecialchars($datos['total_ventas'] ?? '') ?>">

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Fecha de publicación
                    </label>

                    <input type="date"
                           name="fecha_pub"
                           class="form-control"
                           value="<?= htmlspecialchars($datos['fecha_pub']) ?>"
                           required>

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">Contrato</label>

                    <select name="contrato" class="form-select" required>

                        <option value="">Seleccione</option>

                        <option value="1"
                            <?= $datos['contrato'] === '1' ? 'selected' : '' ?>>
                            Sí
                        </option>

                        <option value="0"
                            <?= $datos['contrato'] === '0' ? 'selected' : '' ?>>
                            No
                        </option>

                    </select>

                </div>

                <div class="col-12 mb-3">

                    <label class="form-label">Notas</label>

                    <textarea name="notas"
                              class="form-control"
                              rows="3"
                              maxlength="255"
                              required><?= htmlspecialchars($datos['notas']) ?></textarea>

                </div>

            </div>

            <hr>

            <button type="submit" class="btn btn-primary">
                Guardar Cambios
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
