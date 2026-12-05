<?php
// LOGOUT: cierra la sesión.

// Para borrar una cookie se la vuelve a crear vacía ("") con una fecha de vencimiento en el pasado.
// time() es la hora actual; time() - 3600 es "hace una hora", así que el navegador la elimina enseguida
setcookie("nombre", "", time() - 3600, "/");

// Después mando a la persona a la página de login
header("Location: login.php");
