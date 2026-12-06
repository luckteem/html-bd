<?php
session_start();      // Abre la sesión actual para poder borrarla
$_SESSION = [];       // Vacía todas las variables guardadas en $_SESSION
session_destroy();    // Destruye la sesión por completo en el servidor
header("Location: acceso_restringido.php"); // Manda al usuario a la pantalla de acceso restringido
exit;
