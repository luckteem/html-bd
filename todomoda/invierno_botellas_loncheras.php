<?php
include "requiere_sesion.php";
include "render_categoria.php";
mostrarSubcategoria($con, "invierno_botellas_loncheras", "Invierno, Botellas y Loncheras", "img/invierno_botellas_loncheras.png", ["producto" => "Producto", "temporada" => "Temporada"], $esAdmin);
