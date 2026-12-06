<?php
// Exige que el usuario haya iniciado sesión
include "requiere_sesion.php";
// Carga la plantilla reutilizable mostrarSubcategoria()
include "render_categoria.php";
// Llama a la función indicando: tabla "accesorios", título, imagen, columnas propias y si es admin
// (Las otras 10 páginas de subcategorías funcionan exactamente igual cambiando estos parámetros)
mostrarSubcategoria($con, "accesorios", "Accesorios", "img/Accesorios.png", ["tipo" => "Tipo", "color" => "Color"], $esAdmin);
