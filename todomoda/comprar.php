<?php
include "sesion_usuario.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["accion"] ?? "") === "confirmar_compra") {
    $st = $con->prepare("SELECT id, tabla_producto, id_producto, nombre_producto, precio_unitario, cantidad FROM carrito WHERE id_usuario = ?");
    $st->bind_param("i", $idUsuario);
    $st->execute();
    $res = $st->get_result();

    $items = [];
    $total = 0;
    while ($fila = $res->fetch_assoc()) {
        $subtotal = $fila["precio_unitario"] * $fila["cantidad"];
        $total += $subtotal;
        $fila["subtotal"] = $subtotal;
        $items[] = $fila;
    }
    $st->close();

    if (count($items) > 0) {
        $fecha = date("Y-m-d H:i:s");

        $insCompra = $con->prepare("INSERT INTO compras (id_usuario, total, fecha_compra) VALUES (?, ?, ?)");
        $insCompra->bind_param("iis", $idUsuario, $total, $fecha);
        $insCompra->execute();
        $idCompra = $con->insert_id;
        $insCompra->close();

        foreach ($items as $item) {
            $insDet = $con->prepare("INSERT INTO detalle_compra (id_compra, tabla_producto, id_producto, nombre_producto, precio_unitario, cantidad, subtotal) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $insDet->bind_param(
                "isisiii",
                $idCompra,
                $item["tabla_producto"],
                $item["id_producto"],
                $item["nombre_producto"],
                $item["precio_unitario"],
                $item["cantidad"],
                $item["subtotal"]
            );
            $insDet->execute();
            $insDet->close();

            $tablaLimpia = preg_replace("/[^a-zA-Z0-9_]/", "", $item["tabla_producto"]);
            $idProd = (int)$item["id_producto"];
            $cant   = (int)$item["cantidad"];
            if ($tablaLimpia !== "" && $idProd > 0) {
                $con->query("UPDATE `$tablaLimpia` SET stock = GREATEST(0, stock - $cant) WHERE id = $idProd");
            }
        }

        $delCar = $con->prepare("DELETE FROM carrito WHERE id_usuario = ?");
        $delCar->bind_param("i", $idUsuario);
        $delCar->execute();
        $delCar->close();

        header("Location: mis_compras.php?compra=" . $idCompra);
        exit;
    }
}

header("Location: carrito.php");
exit;
