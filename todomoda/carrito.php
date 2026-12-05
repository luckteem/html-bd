<?php
include "sesion_usuario.php";
$tituloPagina = "Carrito - TODOMODA";
include "header.php";

$st = $con->prepare("SELECT id, tabla_producto, id_producto, nombre_producto, precio_unitario, cantidad FROM carrito WHERE id_usuario = ? ORDER BY id DESC");
$st->bind_param("i", $idUsuario);
$st->execute();
$items = $st->get_result();

$total = 0;
$filas = [];
while ($row = $items->fetch_assoc()) {
    $row["subtotal"] = $row["precio_unitario"] * $row["cantidad"];
    $total += $row["subtotal"];
    $filas[] = $row;
}
$st->close();
?>
<div class="container mt-4">
    <h2 class="titulo">Carrito de compras (Base de datos)</h2>
    <div class="mb-3">
        <a href="catalogo_general.php" class="btn btn-todomoda btn-sm">Seguir viendo catálogo</a>
        <a href="mis_compras.php" class="btn btn-info btn-sm">Ver compras realizadas</a>
    </div>

    <?php if (count($filas) === 0): ?>
        <div class="alert alert-light border">El carrito está vacío. Agregá productos desde cualquier categoría.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered bg-white text-center align-middle">
                <thead>
                    <tr>
                        <th>Categoría</th>
                        <th>Producto</th>
                        <th>Precio unitario</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($filas as $f): ?>
                    <tr>
                        <td><code><?php echo htmlspecialchars($f["tabla_producto"]); ?></code></td>
                        <td><?php echo htmlspecialchars($f["nombre_producto"]); ?></td>
                        <td>$<?php echo number_format($f["precio_unitario"], 0, ",", "."); ?></td>
                        <td>
                            <form method="post" action="carrito_accion.php" class="d-inline-flex gap-1 justify-content-center">
                                <input type="hidden" name="accion" value="actualizar_cantidad">
                                <input type="hidden" name="id_carrito" value="<?php echo (int)$f["id"]; ?>">
                                <input type="number" name="cantidad" value="<?php echo (int)$f["cantidad"]; ?>" min="1" class="form-control form-control-sm" style="width:75px;">
                                <button type="submit" class="btn btn-sm btn-primary">Actualizar</button>
                            </form>
                        </td>
                        <td>$<?php echo number_format($f["subtotal"], 0, ",", "."); ?></td>
                        <td>
                            <form method="post" action="carrito_accion.php" class="d-inline">
                                <input type="hidden" name="accion" value="eliminar">
                                <input type="hidden" name="id_carrito" value="<?php echo (int)$f["id"]; ?>">
                                <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center bg-white p-3 border rounded">
            <h4 class="mb-0">Total: $<?php echo number_format($total, 0, ",", "."); ?></h4>
            <form method="post" action="comprar.php">
                <input type="hidden" name="accion" value="confirmar_compra">
                <button type="submit" class="btn btn-success">Confirmar compra</button>
            </form>
        </div>
    <?php endif; ?>
</div>
<?php include "footer.php"; ?>
