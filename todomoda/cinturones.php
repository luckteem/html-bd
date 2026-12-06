<?php
include "requiere_sesion.php";
include "render_categoria.php";
mostrarSubcategoria($con, "cinturones", "Cinturones", "img/Cinturones.png", ["producto" => "Producto", "talle" => "Talle", "color" => "Color"], $esAdmin);
