<?php
// Se conecta a la base de datos
include "conexion.php";

$mensaje = "";

// Esto se ejecuta solo cuando se aprieta el botón "Entrar"
if (isset($_POST["entrar"])) {
    $email = $_POST["email"];
    $clave = $_POST["clave"];

    // Busco el usuario por email
    $resultado = mysqli_query($con, "SELECT * FROM usuarios WHERE email = '$email'");
    $usuario = mysqli_fetch_assoc($resultado);

    // Si existe y la contraseña coincide, entra
    if ($usuario && password_verify($clave, $usuario["password"])) {
        // Guardo el nombre en una cookie para que el menú muestre "Cerrar sesión"
        setcookie("nombre", $usuario["nombre"], 0, "/");
        header("Location: index.html");
        exit;
    } else {
        $mensaje = "Email o contraseña incorrectos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión - TODOMODA</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="todomoda.css" rel="stylesheet">
</head>
<body>

    <!-- MENÚ -->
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
                    <li class="nav-item" id="menu-login"><a class="nav-link" href="login.php">Iniciar sesión</a></li>
                    <li class="nav-item" id="menu-registro"><a class="nav-link" href="registro.php">Crear cuenta</a></li>
                    <li class="nav-item d-none" id="menu-logout"><a class="nav-link" href="logout.php">Cerrar sesión (<span id="nombre-usuario"></span>)</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5" style="max-width: 400px;">
        <div class="card p-4 card-todomoda">
            <h2 class="titulo">Iniciar sesión</h2>

            <?php if ($mensaje != "") { ?>
                <div class="alert alert-danger"><?php echo $mensaje; ?></div>
            <?php } ?>

            <form method="post">
                <div class="mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                </div>
                <div class="mb-3">
                    <input type="password" name="clave" class="form-control" placeholder="Contraseña" required>
                </div>
                <button type="submit" name="entrar" class="btn btn-todomoda w-100">Entrar</button>
            </form>

            <p class="mt-3 mb-0 text-center">¿No tenés cuenta? <a href="registro.php">Crear cuenta</a></p>
        </div>
    </div>

    <!-- PIE DE PÁGINA -->
    <footer class="text-center text-white py-3 mt-5 footer-todomoda">
        Página imitando a TODOMODA - Trabajo Práctico
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Si existe la cookie "nombre" (la crea login.php), mostramos "Cerrar sesión"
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
