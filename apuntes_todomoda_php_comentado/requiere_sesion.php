<?php
// include_once incluye el archivo una sola vez (si ya se incluyó antes, no lo repite)
include_once "sesion_usuario.php";

// Si $sesionIniciada es false (nadie inició sesión), bloquea el acceso a la página
if (!$sesionIniciada) {
    // $_SERVER["PHP_SELF"] tiene la ruta del archivo actual; basename() deja solo el nombre (ej: "carrito.php")
    $actual = basename($_SERVER["PHP_SELF"] ?? "index.php");
    // header("Location: ...") redirige el navegador hacia acceso_restringido.php
    // urlencode() codifica el texto para que viaje bien dentro de la URL (?desde=...)
    header("Location: acceso_restringido.php?desde=" . urlencode($actual));
    // exit detiene inmediatamente la ejecución del archivo para que no se cargue nada más
    exit;
}
