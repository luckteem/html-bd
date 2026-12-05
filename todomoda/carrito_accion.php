<?php
include "sesion_usuario.php";

$tablasValidas = [
    "accesorios",
    "seccion_infantil",
    "carteras_mochilas",
    "biyuteria",
    "accesorios_pelo",
    "cinturones",
    "make_up",
    "fragancia_kbeauty_selfcare",
    "papeleria_libro_giftcard",
    "invierno_botellas_loncheras",
    "peluches_tazas"
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $accion = $_POST["accion"] ?? "";

    if ($accion === "agregar") {
        $tabla    = $_POST["tabla"] ?? "";
        $idProd   = (int)($_POST["id_producto"] ?? 0);
        $cantidad = max(1, (int)($_POST["cantidad"] ?? 1));

        if (!in_array($tabla, $tablasValidas, true) || $idProd <= 0) {
            header("Location: catalogo_general.php");
            exit;
        }

        $resProd = mysqli_query($con, "SELECT * FROM `$tabla` WHERE id = $idProd");
        $prod = mysqli_fetch_assoc($resProd);

        if (!$prod || (int)$prod["stock"] <= 0) {
            header("Location: " . $tabla . ".php");
            exit;
        }

        $precioReal = (int)$prod["precio"];
        $stockReal  = (int)$prod["stock"];

        if ($tabla === "carteras_mochilas") {
            $nombreReal = $prod["modelo"];
        } elseif ($tabla === "accesorios") {
            $nombreReal = $prod["tipo"] . " (" . $prod["color"] . ")";
        } elseif ($tabla === "cinturones") {
            $nombreReal = $prod["producto"] . " (Talle " . $prod["talle"] . ", " . $prod["color"] . ")";
        } elseif ($tabla === "biyuteria") {
            $nombreReal = $prod["producto"] . " (" . $prod["material"] . ")";
        } elseif ($tabla === "seccion_infantil" || $tabla === "peluches_tazas") {
            $nombreReal = $prod["producto"] . " - " . $prod["personaje"];
        } else {
            $nombreReal = $prod["producto"];
        }

        $st = $con->prepare("SELECT id, cantidad FROM carrito WHERE id_usuario = ? AND tabla_producto = ? AND id_producto = ?");
        $st->bind_param("isi", $idUsuario, $tabla, $idProd);
        $st->execute();
        $st->bind_result($idCarritoExistente, $cantExistente);

        if ($st->fetch()) {
            $st->close();
            $nuevaCant = min($stockReal, $cantExistente + $cantidad);
            $up = $con->prepare("UPDATE carrito SET cantidad = ?, precio_unitario = ?, nombre_producto = ? WHERE id = ? AND id_usuario = ?");
            $up->bind_param("iisii", $nuevaCant, $precioReal, $nombreReal, $idCarritoExistente, $idUsuario);
            $up->execute();
            $up->close();
        } else {
            $st->close();
            $cantInsertar = min($stockReal, $cantidad);
            $hoy = date("Y-m-d H:i:s");
            $ins = $con->prepare("INSERT INTO carrito (id_usuario, tabla_producto, id_producto, nombre_producto, precio_unitario, cantidad, fecha_agregado) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $ins->bind_param("isisiis", $idUsuario, $tabla, $idProd, $nombreReal, $precioReal, $cantInsertar, $hoy);
            $ins->execute();
            $ins->close();
        }

        header("Location: carrito.php");
        exit;
    }

    if ($accion === "actualizar_cantidad") {
        $idCarrito = (int)($_POST["id_carrito"] ?? 0);
        $cantidad  = (int)($_POST["cantidad"] ?? 1);

        if ($cantidad <= 0) {
            $del = $con->prepare("DELETE FROM carrito WHERE id = ? AND id_usuario = ?");
            $del->bind_param("ii", $idCarrito, $idUsuario);
            $del->execute();
            $del->close();
        } else {
            $up = $con->prepare("UPDATE carrito SET cantidad = ? WHERE id = ? AND id_usuario = ?");
            $up->bind_param("iii", $cantidad, $idCarrito, $idUsuario);
            $up->execute();
            $up->close();
        }

        header("Location: carrito.php");
        exit;
    }

    if ($accion === "eliminar") {
        $idCarrito = (int)($_POST["id_carrito"] ?? 0);
        $del = $con->prepare("DELETE FROM carrito WHERE id = ? AND id_usuario = ?");
        $del->bind_param("ii", $idCarrito, $idUsuario);
        $del->execute();
        $del->close();

        header("Location: carrito.php");
        exit;
    }
}

header("Location: carrito.php");
exit;
