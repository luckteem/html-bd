<?php
include "requiere_sesion.php";
$tituloPagina = "Mis compras - TODOMODA";
include "header.php";

$compraDestacada = isset($_GET["compra"]) ? (int)$_GET["compra"] : 0;

// Une 'compras' con 'usuarios' (LEFT JOIN) para obtener el nombre del cliente
$sql = "SELECT c.*, u.nombre AS nombre_cliente
        FROM compras c
        LEFT JOIN usuarios u ON c.id_cliente = u.id";
// Si NO es administrador, filtra para que cada cliente vea solo sus propias compras
if (!$esAdmin) {
    $sql .= " WHERE c.id_cliente = $idCliente";
}
$sql .= " ORDER BY c.id_compra DESC, c.id_producto ASC";

$res = mysqli_query($con, $sql);
$comprasAgrupadas = [];

// Agrupa las filas de la base de datos por 'id_compra' para dibujar una tarjeta por compra
while ($fila = mysqli_fetch_assoc($res)) {
    $idC = (int)$fila["id_compra"];
    if (!isset($comprasAgrupadas[$idC])) {
        $comprasAgrupadas[$idC] = [
            "id_compra" => $idC,
            "id_cliente" => (int)$fila["id_cliente"],
            "nombre_cliente" => $fila["nombre_cliente"] ?: ("Cliente #" . (int)$fila["id_cliente"]),
            "fecha_compra" => $fila["fecha_compra"],
            "total" => 0,
            "items" => []
        ];
    }
    $comprasAgrupadas[$idC]["total"] += (int)$fila["subtotal"];
    $comprasAgrupadas[$idC]["items"][] = $fila;
}
?>
<div class="container mt-4">
    <h2 class="titulo">Resumen de compras realizadas</h2>
    <div class="mb-3">
        <a href="catalogo_general.php" class="btn btn-todomoda btn-sm">Volver al catálogo</a>
        <a href="carrito.php" class="btn btn-primary btn-sm">Ir al carrito</a>
    </div>

    <?php if ($compraDestacada > 0): ?>
        <div class="alert alert-success">Compra #<?php echo $compraDestacada; ?> confirmada y guardada con todos sus productos.</div>
    <?php endif; ?>

    <?php if (count($comprasAgrupadas) === 0): ?>
        <div class="alert alert-light border">Todavía no hay compras registradas.</div>
    <?php else: ?>
        <?php foreach ($comprasAgrupadas as $comp):
            $partesFrase = [];
            foreach ($comp["items"] as $d) {
                $partesFrase[] = $d["nombre_producto"] . " (" . $d["marca_detalle"] . ") a $" . number_format((int)$d["subtotal"], 0, ",", ".");
            }
            // implode(", ", ...) une todos los productos comprados en una sola oración
            $textoResumen = "Compra id" . $comp["id_compra"] . " cliente " . $comp["nombre_cliente"] . ", compro: " . implode(", ", $partesFrase);
        ?>
            <div class="card mb-3 card-todomoda">
                <div class="card-header fw-bold">
                    Compra #<?php echo $comp["id_compra"]; ?> — Cliente ID #<?php echo $comp["id_cliente"]; ?> (<?php echo htmlspecialchars($comp["nombre_cliente"]); ?>) — <?php echo htmlspecialchars($comp["fecha_compra"]); ?>
                </div>
                <div class="card-body bg-white">
                    <p class="mb-1"><strong><?php echo htmlspecialchars($textoResumen); ?></strong></p>
                    <p class="mb-3 text-success fw-bold">Total de la compra: $<?php echo number_format($comp["total"], 0, ",", "."); ?></p>

                    <table class="table table-sm mb-0 text-center">
                        <thead>
                            <tr>
                                <th>ID Compra</th>
                                <th>ID Cliente</th>
                                <th>ID Producto</th>
                                <th>Producto</th>
                                <th>Detalle / Marca</th>
                                <th>Precio unitario</th>
                                <th>Cantidad</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($comp["items"] as $d): ?>
                                <tr>
                                    <td><strong><?php echo (int)$d["id_compra"]; ?></strong></td>
                                    <td><?php echo (int)$d["id_cliente"]; ?></td>
                                    <td><?php echo (int)$d["id_producto"]; ?> (<code><?php echo htmlspecialchars($d["tabla_producto"]); ?></code>)</td>
                                    <td><?php echo htmlspecialchars($d["nombre_producto"]); ?></td>
                                    <td><?php echo htmlspecialchars($d["marca_detalle"]); ?></td>
                                    <td>$<?php echo number_format((int)$d["precio_unitario"], 0, ",", "."); ?></td>
                                    <td><?php echo (int)$d["cantidad"]; ?></td>
                                    <td>$<?php echo number_format((int)$d["subtotal"], 0, ",", "."); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php include "footer.php"; ?>
