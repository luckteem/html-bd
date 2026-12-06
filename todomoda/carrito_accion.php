<?php
include "requiere_sesion.php";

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

    // 1. AGREGAR PRODUCTO AL CARRITO (mismo id de carrito para todos los productos del cliente)
    if ($accion === "agregar") {
        $tabla    = $_POST["tabla"] ?? "";
        $idProd   = (int)($_POST["id_producto"] ?? 0);
        $cantidad = max(1, (int)($_POST["cantidad"] ?? 1));

        if (in_array($tabla, $tablasValidas, true) && $idProd > 0 && $idCliente > 0) {
            $resProd = mysqli_query($con, "SELECT * FROM `$tabla` WHERE id = $idProd");
            if ($resProd && ($prod = mysqli_fetch_assoc($resProd))) {
                $precio = (int)$prod["precio"];
                $nombre = "Producto";
                $detalle = "TODOMODA";

                if ($tabla === "accesorios") {
                    $nombre = $prod["tipo"];
                    $detalle = $prod["color"];
                } elseif ($tabla === "seccion_infantil" || $tabla === "peluches_tazas") {
                    $nombre = $prod["producto"];
                    $detalle = $prod["personaje"];
                } elseif ($tabla === "carteras_mochilas") {
                    $nombre = $prod["modelo"];
                    $detalle = "Carteras y Mochilas";
                } elseif ($tabla === "biyuteria") {
                    $nombre = $prod["producto"];
                    $detalle = $prod["material"];
                } elseif ($tabla === "cinturones") {
                    $nombre = $prod["producto"];
                    $detalle = "Talle " . $prod["talle"] . " - " . $prod["color"];
                } elseif ($tabla === "fragancia_kbeauty_selfcare") {
                    $nombre = $prod["producto"];
                    $detalle = $prod["categoria"];
                } elseif ($tabla === "papeleria_libro_giftcard") {
                    $nombre = $prod["producto"];
                    $detalle = $prod["uso_tipo"];
                } elseif ($tabla === "invierno_botellas_loncheras") {
                    $nombre = $prod["producto"];
                    $detalle = $prod["temporada"];
                } else {
                    $nombre = $prod["producto"];
                }

                $nombreEsc  = mysqli_real_escape_string($con, $nombre);
                $detalleEsc = mysqli_real_escape_string($con, $detalle);

                mysqli_query($con, "CALL sp_agregar_al_carrito($idCarritoActual, $idCliente, '$tabla', $idProd, '$nombreEsc', '$detalleEsc', $precio, $cantidad)");
                while (mysqli_more_results($con)) {
                    mysqli_next_result($con);
                }
            }
        }
        header("Location: carrito.php");
        exit;
    }

    // 2. ACTUALIZAR CANTIDAD
    if ($accion === "actualizar_cantidad") {
        $tabla    = $_POST["tabla_producto"] ?? "";
        $idProd   = (int)($_POST["id_producto"] ?? 0);
        $cantidad = (int)($_POST["cantidad"] ?? 1);

        if (in_array($tabla, $tablasValidas, true) && $idProd > 0) {
            if ($cantidad <= 0) {
                mysqli_query($con, "DELETE FROM carrito WHERE id = $idCarritoActual AND id_cliente = $idCliente AND tabla_producto = '$tabla' AND id_producto = $idProd");
            } else {
                mysqli_query($con, "UPDATE carrito SET cantidad = $cantidad WHERE id = $idCarritoActual AND id_cliente = $idCliente AND tabla_producto = '$tabla' AND id_producto = $idProd");
            }
        }
        header("Location: carrito.php");
        exit;
    }

    // 3. ELIMINAR PRODUCTO DEL CARRITO
    if ($accion === "eliminar") {
        $tabla  = $_POST["tabla_producto"] ?? "";
        $idProd = (int)($_POST["id_producto"] ?? 0);

        if (in_array($tabla, $tablasValidas, true) && $idProd > 0) {
            mysqli_query($con, "DELETE FROM carrito WHERE id = $idCarritoActual AND id_cliente = $idCliente AND tabla_producto = '$tabla' AND id_producto = $idProd");
        }
        header("Location: carrito.php");
        exit;
    }
}

header("Location: carrito.php");
exit;
