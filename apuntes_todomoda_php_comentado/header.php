<?php
// Si la conexión $con todavía no existe, incluye sesion_usuario.php
if (!isset($con)) {
    include "sesion_usuario.php";
}
// Asegura que todas estas variables existan con valores por defecto
$sesionIniciada = $sesionIniciada ?? false;
$nombreUsuario = $nombreUsuario ?? "";
$esAdmin = $esAdmin ?? false;
$idCarritoActual = (int)($idCarritoActual ?? 0);
$idCliente = (int)($idCliente ?? 0);

// Calcula la suma de cantidades de productos en el carrito actual para mostrarlo en el menú
$cantCarrito = 0;
if ($sesionIniciada && $idCliente > 0 && $idCarritoActual > 0) {
    // COALESCE(SUM(cantidad), 0) devuelve 0 si el carrito está vacío (en vez de NULL)
    $qCant = mysqli_query($con, "SELECT COALESCE(SUM(cantidad), 0) AS total_items FROM carrito WHERE id = $idCarritoActual AND id_cliente = $idCliente");
    if ($qCant && ($filaCant = mysqli_fetch_assoc($qCant))) {
        $cantCarrito = (int)$filaCant["total_items"];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($tituloPagina ?? "TODOMODA"); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="todomoda.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-todomoda">
        <div class="container">
            <!-- Si inició sesión, el logo lleva a index.php; si no, lleva a acceso_restringido.php -->
            <a class="navbar-brand fw-bold" href="<?php echo $sesionIniciada ? "index.php" : "acceso_restringido.php"; ?>">TODOMODA</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <?php if ($sesionIniciada): ?>
                        <!-- Menú completo visible solo cuando el usuario inició sesión -->
                        <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
                        <li class="nav-item"><a class="nav-link" href="catalogo_general.php">Catálogo</a></li>
                        <li class="nav-item"><a class="nav-link" href="biyuteria.php">Biyutería</a></li>
                        <li class="nav-item"><a class="nav-link" href="etiquetas_caracteristicas.php">#Hashtags</a></li>
                        <li class="nav-item"><a class="nav-link" href="marcas_colaboracion.php">Colaboraciones</a></li>
                        <li class="nav-item"><a class="nav-link" href="sugerencias_regalo.php">Regalos</a></li>
                        <!-- Si $esAdmin es true, muestra la etiqueta amarilla ADMIN -->
                        <?php if ($esAdmin): ?>
                            <li class="nav-item"><span class="badge bg-warning text-dark mx-1">ADMIN</span></li>
                        <?php endif; ?>
                        <li class="nav-item"><a class="nav-link" href="cambiar_password.php">Mi contraseña</a></li>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">Cerrar sesión (<?php echo htmlspecialchars($nombreUsuario); ?>)</a>
                        </li>
                        <li class="nav-item"><a class="nav-link fw-bold" href="carrito.php">Carrito #<?php echo $idCarritoActual; ?> (<?php echo $cantCarrito; ?>)</a></li>
                        <li class="nav-item"><a class="nav-link" href="mis_compras.php">Mis compras</a></li>
                    <?php else: ?>
                        <!-- Menú reducido visible en login.php, registro.php y cambiar_password.php -->
                        <li class="nav-item"><a class="nav-link" href="acceso_restringido.php">Acceso</a></li>
                        <li class="nav-item"><a class="nav-link" href="login.php">Iniciar sesión</a></li>
                        <li class="nav-item"><a class="nav-link" href="registro.php">Crear cuenta</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
