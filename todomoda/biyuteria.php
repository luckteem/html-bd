<?php
include "sesion_usuario.php";
include "render_categoria.php";
mostrarSubcategoria($con, "biyuteria", "Biyutería", "img/biyuteria.png", ["producto" => "Producto", "material" => "Material"], $esAdmin);
