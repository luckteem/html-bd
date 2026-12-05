<?php
if (!isset($con)) {
    include "sesion_usuario.php";
}
$cantCarrito = 0;
$stBadge = $con->prepare("SELECT COALESCE(SUM(cantidad), 0) FROM carrito WHERE id_usuario = ?");
$stBadge->bind_param("i", $idUsuario);
$stBadge->execute();
$stBadge->bind_result($cantCarrito);
$stBadge->fetch();
$stBadge->close();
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
            <a class="navbar-brand fw-bold" href="index.php">TODOMODA</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="catalogo_general.php">Catálogo</a></li>
                    <li class="nav-item"><a class="nav-link" href="biyuteria.php">Biyutería</a></li>
                    <li class="nav-item"><a class="nav-link" href="etiquetas_caracteristicas.php">#Hashtags</a></li>
                    <li class="nav-item"><a class="nav-link" href="marcas_colaboracion.php">Colaboraciones</a></li>
                    <li class="nav-item"><a class="nav-link" href="sugerencias_regalo.php">Regalos</a></li>
                    <?php if ($esAdmin): ?>
                        <li class="nav-item"><span class="badge bg-warning text-dark mx-2">ADMIN ACTIVO</span></li>
                        <li class="nav-item"><a class="nav-link" href="logout.php">Cerrar sesión (<?php echo htmlspecialchars($_SESSION["nombre"] ?? "Admin"); ?>)</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="login.php">Iniciar sesión</a></li>
                        <li class="nav-item"><a class="nav-link" href="registro.php">Crear cuenta</a></li>
                    <?php endif; ?>
                    <li class="nav-item"><a class="nav-link fw-bold" href="carrito.php">Carrito (<?php echo (int)$cantCarrito; ?>)</a></li>
                    <li class="nav-item"><a class="nav-link" href="mis_compras.php">Mis compras</a></li>
                </ul>
            </div>
        </div>
    </nav>
