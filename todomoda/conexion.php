<?php
$con = mysqli_connect("localhost", "root", "", "todomoda");
if (!$con) {
    die("Error de conexión a la base de datos");
}
mysqli_set_charset($con, "utf8mb4");
