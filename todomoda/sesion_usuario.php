<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "conexion.php";

$sesionIniciada = false;
$idCliente = 0;
$nombreUsuario = "";
$rolUsuario = "invitado";
$esAdmin = false;
$idCarritoActual = 0;

$idSesion = 0;
if (!empty($_SESSION["id_usuario"])) {
    $idSesion = (int)$_SESSION["id_usuario"];
} elseif (!empty($_SESSION["id"])) {
    $idSesion = (int)$_SESSION["id"];
}

// Verificamos que el usuario exista en MySQL
if ($idSesion > 0) {
    $consultaUser = mysqli_query($con, "SELECT id, nombre, rol FROM usuarios WHERE id = $idSesion");
    if ($consultaUser && ($usuarioDb = mysqli_fetch_assoc($consultaUser))) {
        $sesionIniciada = true;
        $idCliente = (int)$usuarioDb["id"];
        $nombreUsuario = $usuarioDb["nombre"];
        $rolUsuario = $usuarioDb["rol"];
        $esAdmin = ($rolUsuario === "admin");

        $_SESSION["id"] = $idCliente;
        $_SESSION["id_usuario"] = $idCliente;
        $_SESSION["nombre"] = $nombreUsuario;
        $_SESSION["rol"] = $rolUsuario;

        // Buscamos si ya tiene un carrito abierto (tabla carrito, columna id)
        $qCar = mysqli_query($con, "SELECT id FROM carrito WHERE id_cliente = $idCliente LIMIT 1");
        if ($qCar && ($filaCar = mysqli_fetch_assoc($qCar))) {
            $_SESSION["id_carrito"] = (int)$filaCar["id"];
        } elseif (empty($_SESSION["id_carrito"])) {
            $qMax1 = mysqli_query($con, "SELECT COALESCE(MAX(id), 0) + 1 AS sig FROM carrito");
            $qMax2 = mysqli_query($con, "SELECT COALESCE(MAX(id_compra), 0) + 1 AS sig FROM compras");
            $m1 = (int)mysqli_fetch_assoc($qMax1)["sig"];
            $m2 = (int)mysqli_fetch_assoc($qMax2)["sig"];
            $_SESSION["id_carrito"] = max($m1, $m2, 1);
        }
        $idCarritoActual = (int)$_SESSION["id_carrito"];
    } else {
        $_SESSION = [];
    }
}

$idUsuario = $idCliente;
