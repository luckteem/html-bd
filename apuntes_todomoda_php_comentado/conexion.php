<?php
// mysqli_connect() abre la conexión con el servidor MySQL:
// 1er dato: servidor ("localhost")
// 2do dato: usuario de MySQL ("root")
// 3er dato: contraseña ("" vacía por defecto en XAMPP)
// 4to dato: nombre de la base de datos ("todomoda")
$con = mysqli_connect("localhost", "root", "", "todomoda");

// Si la conexión falla (!$con es verdadero), die() frena toda la página y muestra el mensaje
if (!$con) {
    die("Error de conexión a la base de datos");
}

// Configura la codificación utf8mb4 para que se vean bien las tildes (á, é, í, ó, ú) y la ñ
mysqli_set_charset($con, "utf8mb4");
