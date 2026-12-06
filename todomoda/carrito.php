<?php
include "requiere_sesion.php";
$tituloPagina = "Carrito - TODOMODA";
include "header.php";

$resCar = mysqli_query($con, "SELECT * FROM carrito WHERE id = $idCarritoActual AND id_cliente = $idCliente ORDER BY tabla_producto, id_producto");
$filas = [];
$total = 0;

while ($r = mysqli_fetch_assoc($resCar)) {
    $subtotal = (int)$r["precio_unitario"] * (int)$r["cantidad"];
    $total += $subtotal;
    $r["subtotal"] = $subtotal;
    $filas[] = $r;
}
?>
<div class="container mt-4">
    <h2 class="titulo">Carrito #<?php echo $idCarritoActual; ?> — Cliente ID #<?php echo $idCliente; ?></h2>
    <div class="mb-3">
        <a href="catalogo_general.php" class="btn btn-todomoda btn-sm">Seguir viendo catálogo</a>
        <a href="mis_compras.php" class="btn btn-info btn-sm">Ver compras realizadas</a>
    </div>

    <?php if (count($filas) === 0): ?>
        <div class="alert alert-light border">El carrito #<?php echo $idCarritoActual; ?> está vacío. Agregá productos desde cualquier categoría.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered bg-white text-center align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>ID Cliente</th>
                        <th>ID Producto</th>
                        <th>Producto</th>
                        <th>Detalle / Marca</th>
                        <th>Precio unitario</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($filas as $f): ?>
                    <tr>
                        <td><strong><?php echo (int)$f["id"]; ?></strong></td>
                        <td><?php echo (int)$f["id_cliente"]; ?></td>
                        <td><?php echo (int)$f["id_producto"]; ?> (<code><?php echo htmlspecialchars($f["tabla_producto"]); ?></code>)</td>
                        <td><?php echo htmlspecialchars($f["nombre_producto"]); ?></td>
                        <td><?php echo htmlspecialchars($f["marca_detalle"]); ?></td>
                        <td>$<?php echo number_format((int)$f["precio_unitario"], 0, ",", "."); ?></td>
                        <td>
                            <form method="post" action="carrito_accion.php" class="d-inline-flex gap-1 justify-content-center">
                                <input type="hidden" name="accion" value="actualizar_cantidad">
                                <input type="hidden" name="tabla_producto" value="<?php echo htmlspecialchars($f["tabla_producto"]); ?>">
                                <input type="hidden" name="id_producto" value="<?php echo (int)$f["id_producto"]; ?>">
                                <input type="number" name="cantidad" value="<?php echo (int)$f["cantidad"]; ?>" min="1" class="form-control form-control-sm" style="width:70px;">
                                <button type="submit" class="btn btn-sm btn-primary">Actualizar</button>
                            </form>
                        </td>
                        <td>$<?php echo number_format($f["subtotal"], 0, ",", "."); ?></td>
                        <td>
                            <form method="post" action="carrito_accion.php" class="d-inline">
                                <input type="hidden" name="accion" value="eliminar">
                                <input type="hidden" name="tabla_producto" value="<?php echo htmlspecialchars($f["tabla_producto"]); ?>">
                                <input type="hidden" name="id_producto" value="<?php echo (int)$f["id_producto"]; ?>">
                                <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center bg-white p-3 border rounded">
            <h4 class="mb-0">Total de la compra: $<?php echo number_format($total, 0, ",", "."); ?></h4>
            <form method="post" action="comprar.php">
                <input type="hidden" name="accion" value="confirmar_compra">
                <button type="submit" class="btn btn-success btn-lg">Comprar</button>
            </form>
        </div>
    <?php endif; ?>
</div>
<?php include "footer.php"; ?>
