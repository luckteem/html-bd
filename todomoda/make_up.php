<?php
include "requiere_sesion.php";
include "render_categoria.php";
mostrarSubcategoria($con, "make_up", "Make Up", "img/make_up.png", ["producto" => "Producto"], $esAdmin);
