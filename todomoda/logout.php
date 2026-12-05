<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
session_unset();
session_destroy();
setcookie("nombre", "", time() - 3600, "/");
setcookie("rol", "", time() - 3600, "/");
header("Location: index.php");
exit;
