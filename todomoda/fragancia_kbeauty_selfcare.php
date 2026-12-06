<?php
include "requiere_sesion.php";
include "render_categoria.php";
mostrarSubcategoria($con, "fragancia_kbeauty_selfcare", "Fragancia, K-Beauty y Self-Care", "img/fragancia_kbeauty_selfcare.png", ["categoria" => "Categoría", "producto" => "Producto"], $esAdmin);
