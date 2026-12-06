<?php
// Inicia sesión si aún no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// $_GET["desde"] lee el parámetro de la URL (ej: acceso_restringido.php?desde=carrito.php)
// El operador ?? "" significa: "si no existe, usá texto vacío"
$paginaSolicitada = $_GET["desde"] ?? "";
$tituloPagina = "Acceso restringido - TODOMODA";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- htmlspecialchars() protege el texto antes de mostrarlo en HTML -->
    <title><?php echo htmlspecialchars($tituloPagina); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="todomoda.css" rel="stylesheet">
</head>
<body>
    <!-- Barra superior simple con botones para ir a Iniciar sesión o Crear cuenta -->
    <nav class="navbar navbar-expand-lg navbar-todomoda">
        <div class="container">
            <a class="navbar-brand fw-bold" href="acceso_restringido.php">TODOMODA</a>
            <div class="ms-auto d-flex gap-2">
                <a href="login.php" class="btn btn-light btn-sm fw-bold">Iniciar sesión</a>
                <a href="registro.php" class="btn btn-outline-light btn-sm">Crear cuenta</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5" style="max-width: 620px;">
        <div class="card card-todomoda p-4 text-center">
            <h2 class="titulo mb-3">No iniciaste sesión</h2>
            <p class="mb-2">
                Para navegar por la tienda, ver productos, agregar al carrito o realizar compras, primero tenés que iniciar sesión.
            </p>
            <!-- Si el usuario intentó entrar directo a una página (ej: carrito.php), le muestra cuál fue -->
            <?php if ($paginaSolicitada !== ""): ?>
                <p class="text-muted small mb-4">
                    Intentaste entrar directamente a: <code><?php echo htmlspecialchars(basename($paginaSolicitada)); ?></code>
                </p>
            <?php endif; ?>

            <div class="d-flex justify-content-center gap-3 flex-wrap mt-2">
                <a href="login.php" class="btn btn-todomoda btn-lg px-4">Iniciar sesión</a>
                <a href="registro.php" class="btn btn-outline-secondary btn-lg px-4">Crear cuenta</a>
            </div>
            <div class="mt-3">
                <a href="cambiar_password.php" class="small text-muted">¿Olvidaste o querés actualizar tu contraseña?</a>
            </div>
        </div>
    </div>

    <footer class="text-center text-white py-3 mt-5 footer-todomoda fixed-bottom">
        Página imitando a TODOMODA - Trabajo Práctico
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
