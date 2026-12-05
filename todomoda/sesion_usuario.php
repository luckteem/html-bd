<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "conexion.php";

if (isset($_SESSION["id_usuario"])) {
    $idUsuario = (int)$_SESSION["id_usuario"];
} elseif (isset($_SESSION["id"])) {
    $idUsuario = (int)$_SESSION["id"];
} else {
    $idUsuario = 1;
}

$esAdmin = (isset($_SESSION["rol"]) && $_SESSION["rol"] === "admin");
