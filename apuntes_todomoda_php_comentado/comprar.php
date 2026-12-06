<?php
include "requiere_sesion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["accion"] ?? "") === "confirmar_compra") {
    // 1. Consulta todos los ítems del carrito para descontar su stock en cada tabla
    $qItems = mysqli_query($con, "SELECT tabla_producto, id_producto, cantidad FROM carrito WHERE id = $idCarritoActual AND id_cliente = $idCliente");
    if ($qItems) {
        while ($item = mysqli_fetch_assoc($qItems)) {
            $t = $item["tabla_producto"];
            $idp = (int)$item["id_producto"];
            $cant = (int)$item["cantidad"];
            // GREATEST(0, stock - $cant) resta el stock asegurando que nunca baje de 0
            mysqli_query($con, "UPDATE `$t` SET stock = GREATEST(0, stock - $cant) WHERE id = $idp");
        }
    }

    // 2. Llama al Stored Procedure sp_confirmar_compra que mueve los productos de 'carrito' a 'compras'
    $res = mysqli_query($con, "CALL sp_confirmar_compra($idCarritoActual, $idCliente)");
    $idCompraGenerada = 0;
    if ($res && ($row = mysqli_fetch_assoc($res))) {
        // Obtiene el número de compra (id_compra) que devolvió el procedimiento
        $idCompraGenerada = (int)$row["id_compra"];
    }
    while (mysqli_more_results($con)) {
        mysqli_next_result($con);
    }

    // 3. Incrementa el ID de carrito en sesión para que la próxima compra use un carrito nuevo
    $_SESSION["id_carrito"] = $idCarritoActual + 1;

    // Redirige a mis_compras.php mostrando el aviso de compra confirmada
    header("Location: mis_compras.php?compra=" . $idCompraGenerada);
    exit;
}

header("Location: carrito.php");
exit;
