# Apuntes del Proyecto TODOMODA (PHP + MySQL - Nivel Principiante)

Este ZIP contiene todos los archivos `.php` y `.sql` del proyecto **comentados línea por línea** para que puedas estudiar y explicar cómo funciona cada parte.

## Resumen de las funciones PHP más usadas

* `mysqli_connect("localhost", "root", "", "todomoda")`: Abre la conexión con MySQL.
* `mysqli_query($con, $sql)`: Envía una consulta SQL (`SELECT`, `INSERT`, `UPDATE`, `DELETE` o `CALL`) a MySQL.
* `mysqli_fetch_assoc($res)`: Lee una fila del resultado de un `SELECT` usando los nombres de las columnas (`$fila["precio"]`).
* `mysqli_fetch_row($res)`: Lee una fila por posición numérica (`$fila[0]`).
* `mysqli_num_rows($res)`: Cuenta cuántas filas devolvió un `SELECT`.
* `mysqli_real_escape_string($con, $texto)`: Limpia comillas en textos ingresados por el usuario antes de meterlos en una consulta SQL.
* `session_start()` / `$_SESSION`: Permite recordar quién inició sesión mientras navega por distintas páginas `.php`.
* `header("Location: archivo.php")`: Redirige automáticamente al usuario hacia otra página.
* `include` / `include_once`: Inserta el código de otro archivo `.php` dentro del actual para no repetir menú, pie de página ni conexión.
* `htmlspecialchars($texto)`: Convierte caracteres especiales (`<`, `>`, `&`) para imprimir textos de forma segura en HTML.
* `number_format($numero, 0, ",", ".")`: Da formato de moneda con puntos de miles (ej: `4500` -> `4.500`).
