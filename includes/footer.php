
        </div>

    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php

$alerta = $_SESSION['alerta'] ?? null;

unset($_SESSION['alerta']);

if (!empty($error)) {
    $alerta = [
        'icon' => 'error',
        'title' => '¡Aviso!',
        'text' => $error
    ];
}

?>

<?php if ($alerta): ?>

<script>
    const alerta = <?= json_encode(
        $alerta,
        JSON_HEX_TAG | JSON_HEX_APOS |
        JSON_HEX_QUOT | JSON_HEX_AMP
    ) ?>;

    alerta.confirmButtonText = 'Aceptar';
    alerta.confirmButtonColor = '#2563eb';

    if (typeof Swal !== 'undefined') {
        Swal.fire(alerta);
    } else {
        alert(alerta.text);
    }
</script>

<?php endif; ?>

</body>
</html>
