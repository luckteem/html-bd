<?php
// Conexión a la base de datos (XAMPP)
$con = mysqli_connect("localhost", "root", "", "todomoda");

if (!$con) {
    die("Error de conexión");
}
