<?php
include "requiere_sesion.php";
include "render_categoria.php";
mostrarSubcategoria($con, "carteras_mochilas", "Carteras y Mochilas", "img/carteras_mochilas.png", ["modelo" => "Modelo"], $esAdmin);
