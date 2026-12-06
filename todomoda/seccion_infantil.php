<?php
include "requiere_sesion.php";
include "render_categoria.php";
mostrarSubcategoria($con, "seccion_infantil", "Sección Infantil", "img/seccion_infantil.png", ["personaje" => "Personaje", "producto" => "Producto"], $esAdmin);
