<?php
include "sesion_usuario.php";
include "render_categoria.php";
mostrarSubcategoria($con, "make_up", "Make Up", "img/make_up.png", ["producto" => "Producto"], $esAdmin);
