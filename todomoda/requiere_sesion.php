<?php
include_once "sesion_usuario.php";
if (!$sesionIniciada) {
    $actual = basename($_SERVER["PHP_SELF"] ?? "index.php");
    header("Location: acceso_restringido.php?desde=" . urlencode($actual));
    exit;
}
