<?php
// CONEXIÓN a la base de datos. Las demás páginas PHP la traen con include "conexion.php"

// mysqli_connect("servidor", "usuario", "contraseña", "nombre de la base")
//   "localhost" = el servidor está en esta misma computadora
//   "root"      = usuario que XAMPP trae por defecto
//   ""          = XAMPP no trae contraseña por defecto, por eso va vacía
//   "todomoda"  = nombre de la base de datos que importaste en phpMyAdmin
$con = mysqli_connect("localhost", "root", "", "todomoda");

// Si la conexión falló ($con vacío), "!" significa "no": se corta todo y se muestra el mensaje.
// Esto pasa, por ejemplo, si MySQL está apagado en XAMPP
if (!$con) {
    die("Error de conexión");
}
