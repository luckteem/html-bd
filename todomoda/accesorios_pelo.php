<?php
include "requiere_sesion.php";
include "render_categoria.php";
mostrarSubcategoria($con, "accesorios_pelo", "Accesorios de Pelo", "img/accesorios_pelo.png", ["producto" => "Producto"], $esAdmin);
