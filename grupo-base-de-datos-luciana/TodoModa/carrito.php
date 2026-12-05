<?php
session_start();

if (!isset($_SESSION["carrito"])) {
    $_SESSION["carrito"] = [];
}

$mensaje = "";

if (isset($_POST["agregar"])) {
    $nombre = $_POST["nombre"];
    $precio = (int) $_POST["precio"];
    $cantidad = (int) $_POST["cantidad"];
    if ($cantidad < 1) {
        $cantidad = 1;
    }
    if (isset($_SESSION["carrito"][$nombre])) {
        $_SESSION["carrito"][$nombre]["cantidad"] += $cantidad;
    } else {
        $_SESSION["carrito"][$nombre] = ["precio" => $precio, "cantidad" => $cantidad];
    }
    header("Location: carrito.php");
    exit;
}

if (isset($_POST["quitar"])) {
    unset($_SESSION["carrito"][$_POST["nombre"]]);
    header("Location: carrito.php");
    exit;
}

if (isset($_POST["vaciar"])) {
    $_SESSION["carrito"] = [];
    header("Location: carrito.php");
    exit;
}

if (isset($_POST["comprar"])) {
    $_SESSION["carrito"] = [];
    $mensaje = "¡Gracias por tu compra!";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Comprar - TODOMODA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="todomoda.css" rel="stylesheet">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-todomoda">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.html">TODOMODA</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.html">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="catalogo_general.html">Catálogo</a></li>
                    <li class="nav-item"><a class="nav-link" href="accesorios.html">Accesorios</a></li>
                    <li class="nav-item"><a class="nav-link" href="etiquetas_caracteristicas.html">#Hashtags</a></li>
                    <li class="nav-item"><a class="nav-link" href="marcas_colaboracion.html">Colaboraciones</a></li>
                    <li class="nav-item"><a class="nav-link" href="seccion_infantil.html">Infantil</a></li>
                    <li class="nav-item"><a class="nav-link" href="carrito.php">Comprar</a></li>
                    <li class="nav-item" id="menu-login"><a class="nav-link" href="login.php">Iniciar sesión</a></li>
                    <li class="nav-item" id="menu-registro"><a class="nav-link" href="registro.php">Crear cuenta</a></li>
                    <li class="nav-item d-none" id="menu-logout"><a class="nav-link" href="logout.php">Cerrar sesión (<span id="nombre-usuario"></span>)</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">

        <?php if ($mensaje != "") { ?>
            <div class="alert alert-success"><?php echo $mensaje; ?></div>
        <?php } ?>

        <h2 class="titulo">Productos</h2>
        <div class="table-responsive">
            <table class="table table-striped text-center bg-white">
                <thead>
                    <tr><th>Producto</th><th>Precio</th><th>Stock</th><th>Comprar</th></tr>
                </thead>
                <tbody>
                <tr><td>Cinturón Negro</td><td>$4.500</td><td>12</td><td><form method="post" class="d-flex justify-content-center gap-2"><input type="hidden" name="nombre" value="Cinturón Negro"><input type="hidden" name="precio" value="4500"><input type="number" name="cantidad" class="form-control form-control-sm" style="width: 70px;" min="1" max="12" value="1"><button type="submit" name="agregar" class="btn btn-todomoda btn-sm">Agregar</button></form></td></tr>
                <tr><td>Stitch Mochila</td><td>$18.000</td><td>6</td><td><form method="post" class="d-flex justify-content-center gap-2"><input type="hidden" name="nombre" value="Stitch Mochila"><input type="hidden" name="precio" value="18000"><input type="number" name="cantidad" class="form-control form-control-sm" style="width: 70px;" min="1" max="6" value="1"><button type="submit" name="agregar" class="btn btn-todomoda btn-sm">Agregar</button></form></td></tr>
                <tr><td>Cartera Tote</td><td>$15.000</td><td>7</td><td><form method="post" class="d-flex justify-content-center gap-2"><input type="hidden" name="nombre" value="Cartera Tote"><input type="hidden" name="precio" value="15000"><input type="number" name="cantidad" class="form-control form-control-sm" style="width: 70px;" min="1" max="7" value="1"><button type="submit" name="agregar" class="btn btn-todomoda btn-sm">Agregar</button></form></td></tr>
                <tr><td>Aros Acero</td><td>$3.500</td><td>25</td><td><form method="post" class="d-flex justify-content-center gap-2"><input type="hidden" name="nombre" value="Aros Acero"><input type="hidden" name="precio" value="3500"><input type="number" name="cantidad" class="form-control form-control-sm" style="width: 70px;" min="1" max="25" value="1"><button type="submit" name="agregar" class="btn btn-todomoda btn-sm">Agregar</button></form></td></tr>
                <tr><td>Hebillas</td><td>$2.000</td><td>40</td><td><form method="post" class="d-flex justify-content-center gap-2"><input type="hidden" name="nombre" value="Hebillas"><input type="hidden" name="precio" value="2000"><input type="number" name="cantidad" class="form-control form-control-sm" style="width: 70px;" min="1" max="40" value="1"><button type="submit" name="agregar" class="btn btn-todomoda btn-sm">Agregar</button></form></td></tr>
                <tr><td>Cinturón clásico S Negro</td><td>$4.500</td><td>10</td><td><form method="post" class="d-flex justify-content-center gap-2"><input type="hidden" name="nombre" value="Cinturón clásico S Negro"><input type="hidden" name="precio" value="4500"><input type="number" name="cantidad" class="form-control form-control-sm" style="width: 70px;" min="1" max="10" value="1"><button type="submit" name="agregar" class="btn btn-todomoda btn-sm">Agregar</button></form></td></tr>
                <tr><td>Labial</td><td>$4.500</td><td>20</td><td><form method="post" class="d-flex justify-content-center gap-2"><input type="hidden" name="nombre" value="Labial"><input type="hidden" name="precio" value="4500"><input type="number" name="cantidad" class="form-control form-control-sm" style="width: 70px;" min="1" max="20" value="1"><button type="submit" name="agregar" class="btn btn-todomoda btn-sm">Agregar</button></form></td></tr>
                <tr><td>Iluminador</td><td>$5.400</td><td>0</td><td><span class="badge bg-secondary">Agotado</span></td></tr>
                <tr><td>Fragancia Body Splash</td><td>$7.500</td><td>15</td><td><form method="post" class="d-flex justify-content-center gap-2"><input type="hidden" name="nombre" value="Fragancia Body Splash"><input type="hidden" name="precio" value="7500"><input type="number" name="cantidad" class="form-control form-control-sm" style="width: 70px;" min="1" max="15" value="1"><button type="submit" name="agregar" class="btn btn-todomoda btn-sm">Agregar</button></form></td></tr>
                <tr><td>Libro para colorear Infantil</td><td>$4.800</td><td>14</td><td><form method="post" class="d-flex justify-content-center gap-2"><input type="hidden" name="nombre" value="Libro para colorear Infantil"><input type="hidden" name="precio" value="4800"><input type="number" name="cantidad" class="form-control form-control-sm" style="width: 70px;" min="1" max="14" value="1"><button type="submit" name="agregar" class="btn btn-todomoda btn-sm">Agregar</button></form></td></tr>
                <tr><td>Bufanda Invierno</td><td>$8.500</td><td>12</td><td><form method="post" class="d-flex justify-content-center gap-2"><input type="hidden" name="nombre" value="Bufanda Invierno"><input type="hidden" name="precio" value="8500"><input type="number" name="cantidad" class="form-control form-control-sm" style="width: 70px;" min="1" max="12" value="1"><button type="submit" name="agregar" class="btn btn-todomoda btn-sm">Agregar</button></form></td></tr>
                <tr><td>Peluche Cinnamoroll</td><td>$12.500</td><td>8</td><td><form method="post" class="d-flex justify-content-center gap-2"><input type="hidden" name="nombre" value="Peluche Cinnamoroll"><input type="hidden" name="precio" value="12500"><input type="number" name="cantidad" class="form-control form-control-sm" style="width: 70px;" min="1" max="8" value="1"><button type="submit" name="agregar" class="btn btn-todomoda btn-sm">Agregar</button></form></td></tr>
                </tbody>
            </table>
        </div>

        <h2 class="titulo mt-5">Mi carrito</h2>
        <div class="table-responsive">
            <table class="table table-striped text-center bg-white">
                <thead>
                    <tr><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th><th></th></tr>
                </thead>
                <tbody>
                <?php
                $total = 0;
                foreach ($_SESSION["carrito"] as $nombre => $producto) {
                    $subtotal = $producto["precio"] * $producto["cantidad"];
                    $total = $total + $subtotal;
                ?>
                    <tr>
                        <td><?php echo $nombre; ?></td>
                        <td>$<?php echo number_format($producto["precio"], 0, ",", "."); ?></td>
                        <td><?php echo $producto["cantidad"]; ?></td>
                        <td>$<?php echo number_format($subtotal, 0, ",", "."); ?></td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="nombre" value="<?php echo $nombre; ?>">
                                <button type="submit" name="quitar" class="btn btn-outline-danger btn-sm">Quitar</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>

                <?php if (empty($_SESSION["carrito"])) { ?>
                    <tr><td colspan="5">Todavía no agregaste nada</td></tr>
                <?php } ?>
                </tbody>
            </table>
        </div>

        <h4 class="text-end">Total: $<?php echo number_format($total, 0, ",", "."); ?></h4>
        <form method="post" class="text-end">
            <button type="submit" name="vaciar" class="btn btn-outline-secondary">Vaciar carrito</button>
            <button type="submit" name="comprar" class="btn btn-todomoda">Finalizar compra</button>
        </form>
    </div>

    <footer class="text-center text-white py-3 mt-5 footer-todomoda">
        Página imitando a TODOMODA - Trabajo Práctico
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        var cookies = document.cookie.split("; ");
        for (var i = 0; i < cookies.length; i++) {
            if (cookies[i].indexOf("nombre=") == 0) {
                var nombre = decodeURIComponent(cookies[i].substring(7).replace(/\+/g, " "));
                document.getElementById("nombre-usuario").textContent = nombre;
                document.getElementById("menu-login").classList.add("d-none");
                document.getElementById("menu-registro").classList.add("d-none");
                document.getElementById("menu-logout").classList.remove("d-none");
            }
        }
    </script>
</body>
</html>
