<?php
include "sesion_usuario.php";
include "render_categoria.php";
mostrarSubcategoria($con, "accesorios", "Accesorios", "img/Accesorios.png", ["tipo" => "Tipo", "color" => "Color"], $esAdmin);
