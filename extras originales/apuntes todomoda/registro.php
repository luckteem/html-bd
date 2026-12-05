<?php
// Traigo la conexión a la base de datos ($con)
include "conexion.php";

// Mensaje de error (vacío por ahora)
$mensaje = "";

// Este bloque solo se ejecuta cuando se apretó el botón "Registrarme" (name="registrar")
if (isset($_POST["registrar"])) {

    // Guardo lo que escribió la persona en el formulario
    $nombre = $_POST["nombre"];
    $email = $_POST["email"];

    // password_hash convierte la contraseña en un código ilegible. Así en la base NUNCA se guarda la clave real
    $clave = password_hash($_POST["clave"], PASSWORD_DEFAULT);

    // Busco si ya existe alguien con ese email
    $resultado = mysqli_query($con, "SELECT * FROM usuarios WHERE email = '$email'");

    // mysqli_num_rows cuenta cuántas filas encontró. Si es más de 0, el email ya está usado
    if (mysqli_num_rows($resultado) > 0) {
        $mensaje = "Ese email ya está registrado.";
    } else {
        // INSERT INTO agrega una fila nueva a la tabla usuarios, con nombre, email y la clave encriptada
        mysqli_query($con, "INSERT INTO usuarios (nombre, email, password) VALUES ('$nombre', '$email', '$clave')");

        // Listo: mando a la persona a iniciar sesión
        header("Location: login.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<!-- DOCTYPE: le avisa al navegador que esto es una página web moderna (HTML5) -->
<html lang="es">
<!-- <html> abre la página. lang="es" indica que el idioma es español -->
<head>
    <!-- HEAD: información de la página que NO se ve (título, estilos, etc.) -->

    <!-- charset UTF-8: para que se vean bien las tildes y la ñ -->
    <meta charset="UTF-8">

    <!-- viewport: hace que la página se adapte al ancho del celular -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- title: el texto que aparece en la pestaña del navegador -->
    <title>Crear cuenta - TODOMODA</title>

    <!-- Bootstrap: librería de estilos ya hecha (botones, tablas, menú...). Se descarga de internet -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Nuestro propio CSS (colores rosas). Va DESPUÉS de Bootstrap para poder cambiarle los colores -->
    <link href="todomoda.css" rel="stylesheet">
</head>

<!-- BODY: todo lo que se ve en la pantalla -->
<body>

    <!-- ========== MENÚ ========== -->
    <!-- nav: barra de navegación. navbar-expand-lg = se ve completa en pantallas grandes y se pliega en el celular -->
    <nav class="navbar navbar-expand-lg navbar-todomoda">
        <!-- container: centra el contenido y le da márgenes a los costados -->
        <div class="container">
            <!-- navbar-brand: el nombre de la tienda. Al tocarlo vuelve al inicio. fw-bold = letra en negrita -->
            <a class="navbar-brand fw-bold" href="index.html">TODOMODA</a>

            <!-- Botón de las 3 rayitas (solo se ve en el celular). Al tocarlo abre o cierra el menú con id="menu" -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Esta parte es la que se esconde y se muestra con el botón de arriba -->
            <div class="collapse navbar-collapse" id="menu">
                <!-- ul: lista de enlaces. ms-auto = los empuja hacia la derecha -->
                <ul class="navbar-nav ms-auto">
                    <!-- li: un elemento de la lista. a href="...": enlace que lleva a otra página -->
                    <li class="nav-item"><a class="nav-link" href="index.html">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="catalogo_general.html">Catálogo</a></li>
                    <li class="nav-item"><a class="nav-link" href="accesorios.html">Accesorios</a></li>
                    <li class="nav-item"><a class="nav-link" href="etiquetas_caracteristicas.html">#Hashtags</a></li>
                    <li class="nav-item"><a class="nav-link" href="marcas_colaboracion.html">Colaboraciones</a></li>
                    <li class="nav-item"><a class="nav-link" href="seccion_infantil.html">Infantil</a></li>

                    <!-- Estos dos se ven cuando NO iniciaste sesión. El id sirve para que el JavaScript de abajo los encuentre -->
                    <li class="nav-item" id="menu-login"><a class="nav-link" href="login.php">Iniciar sesión</a></li>
                    <li class="nav-item" id="menu-registro"><a class="nav-link" href="registro.php">Crear cuenta</a></li>

                    <!-- Este está oculto (d-none = display none) y aparece cuando SÍ iniciaste sesión.
                         El span vacío se rellena con tu nombre desde JavaScript -->
                    <li class="nav-item d-none" id="menu-logout"><a class="nav-link" href="logout.php">Cerrar sesión (<span id="nombre-usuario"></span>)</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ========== CONTENIDO DE LA PÁGINA ========== -->
    <!-- Contenedor angosto y centrado (igual que en login) -->
    <div class="container mt-5" style="max-width: 400px;">
        <div class="card p-4 card-todomoda">
            <h2 class="titulo">Crear cuenta</h2>

            <!-- Alerta roja que solo aparece si $mensaje tiene algo (por ejemplo, email repetido) -->
            <?php if ($mensaje != "") { ?>
                <div class="alert alert-danger"><?php echo $mensaje; ?></div>
            <?php } ?>

            <!-- Formulario: method="post" envía los datos a esta misma página -->
            <form method="post">
                <div class="mb-3">
                    <!-- type="text" = texto común. name="nombre" es como lo recibe PHP -->
                    <input type="text" name="nombre" class="form-control" placeholder="Nombre" required>
                </div>
                <div class="mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                </div>
                <div class="mb-3">
                    <!-- minlength="6" = la contraseña tiene que tener al menos 6 caracteres -->
                    <input type="password" name="clave" class="form-control" placeholder="Contraseña (mínimo 6)" minlength="6" required>
                </div>
                <button type="submit" name="registrar" class="btn btn-todomoda w-100">Registrarme</button>
            </form>

            <p class="mt-3 mb-0 text-center">¿Ya tenés cuenta? <a href="login.php">Iniciar sesión</a></p>
        </div>
    </div>

    <!-- ========== PIE DE PÁGINA ========== -->
    <!-- footer: parte de abajo. text-center = texto centrado, text-white = letra blanca,
         py-3 = espacio arriba y abajo, mt-5 = separación con lo de arriba -->
    <footer class="text-center text-white py-3 mt-5 footer-todomoda">
        Página imitando a TODOMODA - Trabajo Práctico
    </footer>

    <!-- JavaScript de Bootstrap: hace funcionar el botón de las 3 rayitas del menú -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Nuestro JavaScript: decide si mostrar "Iniciar sesión" o "Cerrar sesión" -->
    <script>
        // Las cookies son notitas que el navegador guarda. login.php crea una llamada "nombre".
        // document.cookie trae todas las cookies juntas en un solo texto; split las separa en una lista
        var cookies = document.cookie.split("; ");

        // for: recorre la lista, cookie por cookie
        for (var i = 0; i < cookies.length; i++) {

            // Si esta cookie empieza con "nombre=", es la que crea login.php (o sea, hay sesión iniciada)
            if (cookies[i].indexOf("nombre=") == 0) {

                // Saco el nombre (lo que viene después de "nombre=") y lo dejo legible (tildes y espacios)
                var nombre = decodeURIComponent(cookies[i].substring(7).replace(/\+/g, " "));

                // Escribo el nombre dentro del span del menú
                document.getElementById("nombre-usuario").textContent = nombre;

                // Escondo "Iniciar sesión" y "Crear cuenta" (les agrego d-none)
                document.getElementById("menu-login").classList.add("d-none");
                document.getElementById("menu-registro").classList.add("d-none");

                // Muestro "Cerrar sesión" (le saco d-none)
                document.getElementById("menu-logout").classList.remove("d-none");
            }
        }
    </script>
</body>
</html>
