<?php
include "sesion_usuario.php";
$tituloPagina = "Mis compras - TODOMODA";
include "header.php";

$compraDestacada = isset($_GET["compra"]) ? (int)$_GET["compra"] : 0;

$st = $con->prepare("SELECT id, total, fecha_compra FROM compras WHERE id_usuario = ? ORDER BY id DESC");
$st->bind_param("i", $idUsuario);
$st->execute();
$comprasRes = $st->get_result();
$compras = [];
while ($c = $comprasRes->fetch_assoc()) {
    $compras[] = $c;
}
$st->close();
?>
<div class="container mt-4">
    <h2 class="titulo">Compras realizadas</h2>
    <div class="mb-3">
        <a href="catalogo_general.php" class="btn btn-todomoda btn-sm">Volver al catálogo</a>
        <a href="carrito.php" class="btn btn-primary btn-sm">Ir al carrito</a>
    </div>

    <?php if ($compraDestacada > 0): ?>
        <div class="alert alert-success">Compra #<?php echo $compraDestacada; ?> registrada correctamente en la base de datos y stock actualizado.</div>
    <?php endif; ?>

    <?php if (count($compras) === 0): ?>
        <div class="alert alert-light border">Todavía no realizaste compras.</div>
    <?php else: ?>
        <?php foreach ($compras as $comp): ?>
            <div class="card mb-3">
                <div class="card-header">
                    <strong>Compra #<?php echo (int)$comp["id"]; ?></strong> — Fecha: <?php echo htmlspecialchars($comp["fecha_compra"]); ?> — Total: <strong>$<?php echo number_format($comp["total"], 0, ",", "."); ?></strong>
                </div>
                <div class="card-body">
                    <?php
                    $stDet = $con->prepare("SELECT tabla_producto, nombre_producto, precio_unitario, cantidad, subtotal FROM detalle_compra WHERE id_compra = ?");
                    $stDet->bind_param("i", $comp["id"]);
                    $stDet->execute();
                    $detRes = $stDet->get_result();
                    ?>
                    <table class="table table-sm mb-0 text-center">
                        <thead>
                            <tr><th>Categoría</th><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th></tr>
                        </thead>
                        <tbody>
                            <?php while ($d = $detRes->fetch_assoc()): ?>
                                <tr>
                                    <td><code><?php echo htmlspecialchars($d["tabla_producto"]); ?></code></td>
                                    <td><?php echo htmlspecialchars($d["nombre_producto"]); ?></td>
                                    <td>$<?php echo number_format($d["precio_unitario"], 0, ",", "."); ?></td>
                                    <td><?php echo (int)$d["cantidad"]; ?></td>
                                    <td>$<?php echo number_format($d["subtotal"], 0, ",", "."); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                    <?php $stDet->close(); ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php include "footer.php"; ?>
