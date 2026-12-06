<?php
// Exige haber iniciado sesión; si no, redirige a acceso_restringido.php
include "requiere_sesion.php";
$tituloPagina = "Inicio - TODOMODA";
include "header.php";

// Consulta todas las subcategorías registradas en catalogo_general
$resCat = mysqli_query($con, "SELECT id, subcategoria, archivo FROM catalogo_general ORDER BY id ASC");

// mysqli_fetch_row() devuelve la fila como un array numérico ([0] es el primer valor del SELECT)
$cEtiquetas = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM etiquetas_caracteristicas"))[0];
$cMarcas    = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM marcas_colaboracion"))[0];
$cRegalos   = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM sugerencias_regalo"))[0];
?>
<div class="portada text-center text-white py-5">
    <h1 class="display-4 fw-bold">TODOMODA</h1>
    <p class="lead">Catálogo dinámico conectado a MySQL</p>
</div>

<div class="container mt-4">
    <h2 class="titulo">Categorías</h2>
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
        <!-- Tarjetas fijas de secciones generales -->
        <div class="col">
            <a href="catalogo_general.php" class="text-decoration-none">
                <div class="card h-100 text-center card-todomoda">
                    <div class="card-body">
                        <h5 class="card-title">Catálogo General</h5>
                        <p class="card-text text-muted">Todas las subcategorías</p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col">
            <a href="etiquetas_caracteristicas.php" class="text-decoration-none">
                <div class="card h-100 text-center card-todomoda">
                    <div class="card-body">
                        <h5 class="card-title">Etiquetas (#Hashtags)</h5>
                        <p class="card-text text-muted"><?php echo (int)$cEtiquetas; ?> etiquetas</p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col">
            <a href="marcas_colaboracion.php" class="text-decoration-none">
                <div class="card h-100 text-center card-todomoda">
                    <div class="card-body">
                        <h5 class="card-title">Marcas de Colaboración</h5>
                        <p class="card-text text-muted"><?php echo (int)$cMarcas; ?> colaboraciones</p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col">
            <a href="sugerencias_regalo.php" class="text-decoration-none">
                <div class="card h-100 text-center card-todomoda">
                    <div class="card-body">
                        <h5 class="card-title">Sugerencias de Regalo</h5>
                        <p class="card-text text-muted"><?php echo (int)$cRegalos; ?> sugerencias</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Bucle while: recorre cada fila de catalogo_general y dibuja una tarjeta -->
        <?php while ($cat = mysqli_fetch_assoc($resCat)):
            // str_replace() quita ".php" de "accesorios.php" para obtener el nombre de la tabla ("accesorios")
            $tablaNombre = str_replace(".php", "", $cat["archivo"]);
            $cntProd = 0;
            // Verifica que exista la tabla en MySQL antes de contar sus filas
            $check = mysqli_query($con, "SHOW TABLES LIKE '$tablaNombre'");
            if (mysqli_num_rows($check) > 0) {
                $cntProd = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM `$tablaNombre`"))[0];
            }
        ?>
            <div class="col">
                <a href="<?php echo htmlspecialchars($cat["archivo"]); ?>" class="text-decoration-none">
                    <div class="card h-100 text-center card-todomoda">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo (int)$cat["id"] . ". " . htmlspecialchars($cat["subcategoria"]); ?></h5>
                            <p class="card-text text-muted"><?php echo (int)$cntProd; ?> productos</p>
                        </div>
                    </div>
                </a>
            </div>
        <?php endwhile; ?>
    </div>
</div>
<?php include "footer.php"; ?>
