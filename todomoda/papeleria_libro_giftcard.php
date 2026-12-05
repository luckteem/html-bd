<?php
include "sesion_usuario.php";
include "render_categoria.php";
mostrarSubcategoria($con, "papeleria_libro_giftcard", "Papelería, Libros y Gift Card", "img/papeleria_libro_giftcard.png", ["producto" => "Producto", "uso_tipo" => "Uso / Tipo"], $esAdmin);
