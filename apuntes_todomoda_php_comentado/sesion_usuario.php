<?php
// session_status() revisa si ya hay una sesión activa.
// Si no la hay (PHP_SESSION_NONE), session_start() la inicia para poder usar $_SESSION.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Trae el archivo conexion.php para tener disponible la variable $con
include "conexion.php";

// Inicializamos variables con valores por defecto (por si el visitante NO inició sesión)
$sesionIniciada = false;
$idCliente = 0;
$nombreUsuario = "";
$rolUsuario = "invitado";
$esAdmin = false;
$idCarritoActual = 0;

// Revisa si existe un ID de usuario guardado en la sesión del servidor ($_SESSION)
$idSesion = 0;
if (!empty($_SESSION["id_usuario"])) {
    // (int) convierte el valor a número entero por seguridad
    $idSesion = (int)$_SESSION["id_usuario"];
} elseif (!empty($_SESSION["id"])) {
    $idSesion = (int)$_SESSION["id"];
}

// Si hay un ID guardado en sesión, consulta en MySQL que ese usuario siga existiendo
if ($idSesion > 0) {
    $consultaUser = mysqli_query($con, "SELECT id, nombre, rol FROM usuarios WHERE id = $idSesion");

    // mysqli_fetch_assoc() extrae la fila como un arreglo asociativo (ej: $usuarioDb["nombre"])
    if ($consultaUser && ($usuarioDb = mysqli_fetch_assoc($consultaUser))) {
        $sesionIniciada = true;
        $idCliente = (int)$usuarioDb["id"];
        $nombreUsuario = $usuarioDb["nombre"];
        $rolUsuario = $usuarioDb["rol"];
        // $esAdmin será true (verdadero) únicamente si la columna 'rol' vale 'admin'
        $esAdmin = ($rolUsuario === "admin");

        // Actualiza los datos en $_SESSION para mantenerlos sincronizados
        $_SESSION["id"] = $idCliente;
        $_SESSION["id_usuario"] = $idCliente;
        $_SESSION["nombre"] = $nombreUsuario;
        $_SESSION["rol"] = $rolUsuario;

        // Revisa si este cliente ya tiene un carrito abierto con productos en la tabla 'carrito'
        $qCar = mysqli_query($con, "SELECT id FROM carrito WHERE id_cliente = $idCliente LIMIT 1");
        if ($qCar && ($filaCar = mysqli_fetch_assoc($qCar))) {
            // Si ya tiene carrito, usa ese mismo número de ID de carrito
            $_SESSION["id_carrito"] = (int)$filaCar["id"];
        } elseif (empty($_SESSION["id_carrito"])) {
            // Si no tiene carrito abierto, busca el número más alto entre carrito y compras y le suma 1
            $qMax1 = mysqli_query($con, "SELECT COALESCE(MAX(id), 0) + 1 AS sig FROM carrito");
            $qMax2 = mysqli_query($con, "SELECT COALESCE(MAX(id_compra), 0) + 1 AS sig FROM compras");
            $m1 = (int)mysqli_fetch_assoc($qMax1)["sig"];
            $m2 = (int)mysqli_fetch_assoc($qMax2)["sig"];
            // max() devuelve el número más grande entre los valores pasados
            $_SESSION["id_carrito"] = max($m1, $m2, 1);
        }
        $idCarritoActual = (int)$_SESSION["id_carrito"];
    } else {
        // Si el usuario fue borrado de la base de datos, vacía $_SESSION para evitar errores
        $_SESSION = [];
    }
}

// Alias por compatibilidad por si alguna consulta usa $idUsuario
$idUsuario = $idCliente;
