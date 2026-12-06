<?php
include "requiere_sesion.php";
$tituloPagina = "Catálogo General - TODOMODA";
include "header.php";

// Trae todas las subcategorías ordenadas por ID
$res = mysqli_query($con, "SELECT id, subcategoria, archivo FROM catalogo_general ORDER BY id ASC");
?>
<div class="container mt-4">
    <h2 class="titulo">Catálogo General</h2>
    <div class="table-responsive">
        <table class="table table-striped table-hover text-center bg-white align-middle">
            <thead>
                <tr><th>ID</th><th>Subcategoría</th><th>Ver productos</th></tr>
            </thead>
            <tbody>
                <!-- Dibuja una fila por cada subcategoría encontrada -->
                <?php while ($fila = mysqli_fetch_assoc($res)): ?>
                    <tr>
                        <td><?php echo (int)$fila["id"]; ?></td>
                        <td><?php echo htmlspecialchars($fila["subcategoria"]); ?></td>
                        <td><a href="<?php echo htmlspecialchars($fila["archivo"]); ?>" class="btn btn-sm btn-todomoda">Ver productos &rarr;</a></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <div class="text-center mt-3">
        <a href="index.php" class="btn btn-todomoda">&larr; Volver al inicio</a>
    </div>
</div>
<?php include "footer.php"; ?>
