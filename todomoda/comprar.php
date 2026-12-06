<?php
include "requiere_sesion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["accion"] ?? "") === "confirmar_compra") {
    // 1. Descontamos el stock de cada producto del carrito
    $qItems = mysqli_query($con, "SELECT tabla_producto, id_producto, cantidad FROM carrito WHERE id = $idCarritoActual AND id_cliente = $idCliente");
    if ($qItems) {
        while ($item = mysqli_fetch_assoc($qItems)) {
            $t = $item["tabla_producto"];
            $idp = (int)$item["id_producto"];
            $cant = (int)$item["cantidad"];
            mysqli_query($con, "UPDATE `$t` SET stock = GREATEST(0, stock - $cant) WHERE id = $idp");
        }
    }

    // 2. Llamamos al Stored Procedure para pasar el carrito a la tabla compras y vaciar el carrito
    $res = mysqli_query($con, "CALL sp_confirmar_compra($idCarritoActual, $idCliente)");
    $idCompraGenerada = 0;
    if ($res && ($row = mysqli_fetch_assoc($res))) {
        $idCompraGenerada = (int)$row["id_compra"];
    }
    while (mysqli_more_results($con)) {
        mysqli_next_result($con);
    }

    // 3. Avanzamos el id de carrito para la próxima compra
    $_SESSION["id_carrito"] = $idCarritoActual + 1;

    header("Location: mis_compras.php?compra=" . $idCompraGenerada);
    exit;
}

header("Location: carrito.php");
exit;
