<?php
include "sesion_usuario.php";
include "render_categoria.php";
mostrarSubcategoria($con, "peluches_tazas", "Peluches y Tazas", "img/peluches_tazas.png", ["producto" => "Producto", "personaje" => "Personaje"], $esAdmin);
