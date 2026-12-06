<?php
include "requiere_sesion.php";
$tituloPagina = "Etiquetas Características - TODOMODA";
include "header.php";

// Consulta todas las etiquetas de la tabla
$res = mysqli_query($con, "SELECT id, hashtag FROM etiquetas_caracteristicas ORDER BY id ASC");
?>
<div class="container mt-4">
    <h2 class="titulo">Etiquetas Características</h2>

    <!-- Si es Admin, muestra el formulario para crear un nuevo #Hashtag -->
    <?php if ($esAdmin): ?>
        <div class="card mb-4 border-warning">
            <div class="card-header bg-warning text-dark fw-bold">Modo Administrador: Crear etiqueta</div>
            <div class="card-body bg-white">
                <form method="post" action="admin_accion.php" class="row g-2">
                    <input type="hidden" name="accion" value="agregar">
                    <input type="hidden" name="tabla" value="etiquetas_caracteristicas">
                    <input type="hidden" name="volver" value="etiquetas_caracteristicas.php">
                    <div class="col-md-8">
                        <input type="text" name="hashtag" class="form-control form-control-sm" placeholder="#NuevaEtiqueta" required>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-sm btn-success w-100">Crear etiqueta</button>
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
                    <th>Hashtag</th>
                    <?php if ($esAdmin): ?><th>Acciones (Admin)</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php while ($fila = mysqli_fetch_assoc($res)): ?>
                    <tr>
                        <td><?php echo (int)$fila["id"]; ?></td>
                        <td><span class="etiqueta"><?php echo htmlspecialchars($fila["hashtag"]); ?></span></td>
                        <?php if ($esAdmin): ?>
                            <td>
                                <!-- Formulario en línea para editar el texto del hashtag -->
                                <form method="post" action="admin_accion.php" class="d-inline-flex gap-1">
                                    <input type="hidden" name="accion" value="editar">
                                    <input type="hidden" name="tabla" value="etiquetas_caracteristicas">
                                    <input type="hidden" name="id" value="<?php echo (int)$fila["id"]; ?>">
                                    <input type="hidden" name="volver" value="etiquetas_caracteristicas.php">
                                    <input type="text" name="hashtag" value="<?php echo htmlspecialchars($fila["hashtag"]); ?>" class="form-control form-control-sm" style="width:140px;" required>
                                    <button type="submit" class="btn btn-sm btn-warning">Actualizar</button>
                                </form>
                                <!-- Formulario para eliminar el hashtag -->
                                <form method="post" action="admin_accion.php" class="d-inline" onsubmit="return confirm('¿Eliminar esta etiqueta?');">
                                    <input type="hidden" name="accion" value="eliminar">
                                    <input type="hidden" name="tabla" value="etiquetas_caracteristicas">
                                    <input type="hidden" name="id" value="<?php echo (int)$fila["id"]; ?>">
                                    <input type="hidden" name="volver" value="etiquetas_caracteristicas.php">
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
