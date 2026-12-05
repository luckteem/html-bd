<?php
// Todo lo que está entre la etiqueta que abre PHP (arriba) y la que lo cierra (más abajo)
// lo ejecuta el servidor (XAMPP) ANTES de mandar la página al navegador.

// include = "traer otro archivo". conexion.php crea la variable $con, que es la conexión a la base de datos
include "conexion.php";

// Variable (empieza con $). Guarda el mensaje de error que se mostrará. Por ahora está vacía ("")
$mensaje = "";

// $_POST trae lo que se envió desde el formulario. isset pregunta "¿existe?".
// "entrar" es el name del botón del formulario: este if solo se cumple cuando se APRETÓ el botón
if (isset($_POST["entrar"])) {

    // Guardo en variables lo que la persona escribió. "email" y "clave" son los name de los campos del formulario
    $email = $_POST["email"];
    $clave = $_POST["clave"];

    // mysqli_query manda una consulta SQL a la base de datos ($con).
    // Esta consulta dice: "traeme todo (*) de la tabla usuarios donde el email sea este"
    $resultado = mysqli_query($con, "SELECT * FROM usuarios WHERE email = '$email'");

    // mysqli_fetch_assoc convierte el resultado en una lista con nombres: $usuario["nombre"], $usuario["password"], etc.
    // Si no existe ese email, $usuario queda vacío
    $usuario = mysqli_fetch_assoc($resultado);

    // && significa "y". Pregunto: ¿existe el usuario Y la contraseña escrita coincide con la guardada?
    // password_verify compara la clave escrita con la clave encriptada de la base de datos
    if ($usuario && password_verify($clave, $usuario["password"])) {

        // setcookie crea la cookie "nombre" con el nombre del usuario.
        // 0 = dura hasta que cierres el navegador, "/" = vale para todas las páginas del sitio.
        // El JavaScript del menú lee esta cookie para mostrar "Cerrar sesión"
        setcookie("nombre", $usuario["nombre"], 0, "/");

        // header("Location: ...") redirige al navegador a otra página (acá, al inicio)
        header("Location: index.html");

        // exit corta el programa acá, para que no siga ejecutando nada más
        exit;
    } else {
        // Si algo no coincidió, guardo el mensaje de error para mostrarlo en el formulario
        $mensaje = "Email o contraseña incorrectos.";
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
    <title>Iniciar sesión - TODOMODA</title>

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
    <!-- Contenedor angosto (400px) y centrado, con separación arriba (mt-5) -->
    <div class="container mt-5" style="max-width: 400px;">
        <!-- card = tarjeta blanca de Bootstrap. p-4 = espacio interior -->
        <div class="card p-4 card-todomoda">
            <h2 class="titulo">Iniciar sesión</h2>

            <!-- Si hay un mensaje de error ($mensaje no está vacío), se muestra una alerta roja.
                 Si está vacío, esta parte no aparece. echo = escribir en la página -->
            <?php if ($mensaje != "") { ?>
                <div class="alert alert-danger"><?php echo $mensaje; ?></div>
            <?php } ?>

            <!-- form: formulario. method="post" = envía los datos de forma oculta (no se ven en la dirección).
                 Como no tiene action, se envía a esta misma página (por eso el PHP de arriba lo recibe) -->
            <form method="post">
                <!-- mb-3 = separación abajo de cada campo -->
                <div class="mb-3">
                    <!-- input: campo para escribir. type="email" revisa que parezca un email.
                         name = el nombre con el que PHP lo recibe ($_POST["email"]).
                         form-control = estilo de Bootstrap, placeholder = texto gris de ayuda,
                         required = no deja enviar el formulario si está vacío -->
                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                </div>
                <div class="mb-3">
                    <!-- type="password" muestra puntitos en vez de las letras -->
                    <input type="password" name="clave" class="form-control" placeholder="Contraseña" required>
                </div>
                <!-- type="submit" = botón que envía el formulario. name="entrar" es el que PHP busca con isset.
                     w-100 = ocupa todo el ancho -->
                <button type="submit" name="entrar" class="btn btn-todomoda w-100">Entrar</button>
            </form>

            <!-- Enlace para ir a crear una cuenta nueva -->
            <p class="mt-3 mb-0 text-center">¿No tenés cuenta? <a href="registro.php">Crear cuenta</a></p>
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
