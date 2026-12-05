<?php
include "sesion_usuario.php";
$tituloPagina = "Marcas de Colaboración - TODOMODA";
include "header.php";

$res = mysqli_query($con, "SELECT id, marca, coleccion FROM marcas_colaboracion ORDER BY id ASC");
?>
<div class="container mt-4">
    <h2 class="titulo">Marcas de Colaboración</h2>

    <?php if ($esAdmin): ?>
        <div class="card mb-4 border-warning">
            <div class="card-header bg-warning text-dark fw-bold">Modo Administrador: Agregar colaboración</div>
            <div class="card-body bg-white">
                <form method="post" action="admin_accion.php" class="row g-2">
                    <input type="hidden" name="accion" value="agregar">
                    <input type="hidden" name="tabla" value="marcas_colaboracion">
                    <input type="hidden" name="volver" value="marcas_colaboracion.php">
                    <div class="col-md-5">
                        <input type="text" name="marca" class="form-control form-control-sm" placeholder="Marca" required>
                    </div>
                    <div class="col-md-5">
                        <input type="text" name="coleccion" class="form-control form-control-sm" placeholder="Colección" required>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-sm btn-success w-100">Agregar</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-striped table-hover text-center bg-white align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Marca</th>
                    <th>Colección</th>
                    <?php if ($esAdmin): ?><th>Acciones (Admin)</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php while ($fila = mysqli_fetch_assoc($res)): ?>
                    <tr>
                        <td><?php echo (int)$fila["id"]; ?></td>
                        <td><?php echo htmlspecialchars($fila["marca"]); ?></td>
                        <td><?php echo htmlspecialchars($fila["coleccion"]); ?></td>
                        <?php if ($esAdmin): ?>
                            <td>
                                <form method="post" action="admin_accion.php" class="d-inline-flex gap-1">
                                    <input type="hidden" name="accion" value="editar">
                                    <input type="hidden" name="tabla" value="marcas_colaboracion">
                                    <input type="hidden" name="id" value="<?php echo (int)$fila["id"]; ?>">
                                    <input type="hidden" name="volver" value="marcas_colaboracion.php">
                                    <input type="text" name="marca" value="<?php echo htmlspecialchars($fila["marca"]); ?>" class="form-control form-control-sm" required>
                                    <input type="text" name="coleccion" value="<?php echo htmlspecialchars($fila["coleccion"]); ?>" class="form-control form-control-sm" required>
                                    <button type="submit" class="btn btn-sm btn-warning">Guardar</button>
                                </form>
                                <form method="post" action="admin_accion.php" class="d-inline" onsubmit="return confirm('¿Eliminar esta colaboración?');">
                                    <input type="hidden" name="accion" value="eliminar">
                                    <input type="hidden" name="tabla" value="marcas_colaboracion">
                                    <input type="hidden" name="id" value="<?php echo (int)$fila["id"]; ?>">
                                    <input type="hidden" name="volver" value="marcas_colaboracion.php">
                                    <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                                </form>
                            </td>
                        <?php endif; ?>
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
