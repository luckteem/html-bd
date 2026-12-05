<?php
// Borra la cookie (cierra la sesión) y vuelve al login
setcookie("nombre", "", time() - 3600, "/");
header("Location: login.php");
