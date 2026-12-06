<?php
include "sesion_usuario.php";

$error = "";
$exito = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Lee y limpia los datos enviados desde el formulario
    $nombre = mysqli_real_escape_string($con, trim($_POST["nombre"] ?? ""));
    $email = mysqli_real_escape_string($con, trim($_POST["email"] ?? ""));
    $password = mysqli_real_escape_string($con, $_POST["password"] ?? "");

    // strlen() mide la cantidad de caracteres de la contraseña
    if ($nombre === "" || $email === "" || strlen($password) < 4) {
        $error = "Completá nombre, correo y una contraseña de al menos 4 caracteres.";
    } else {
        // Verifica si el correo ya existe en la tabla usuarios
        $existe = mysqli_query($con, "SELECT id FROM usuarios WHERE email = '$email'");
        // mysqli_num_rows() devuelve cuántas filas trajo la consulta
        if (mysqli_num_rows($existe) > 0) {
            $error = "Ese correo ya está registrado.";
        } else {
            // Inserta el nuevo registro en la tabla usuarios con rol 'cliente'
            mysqli_query($con, "INSERT INTO usuarios (nombre, email, password, rol) VALUES ('$nombre', '$email', '$password', 'cliente')");
            $exito = "Cuenta creada correctamente. Ya podés iniciar sesión.";
        }
    }
}

$tituloPagina = "Crear cuenta - TODOMODA";
include "header.php";
?>
<div class="container mt-4" style="max-width: 480px;">
    <h2 class="titulo">Crear cuenta</h2>
    <?php if ($error !== ""): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <?php if ($exito !== ""): ?><div class="alert alert-success"><?php echo htmlspecialchars($exito); ?> <a href="login.php">Iniciar sesión</a></div><?php endif; ?>
    <form method="post" action="registro.php" class="bg-white p-4 border rounded">
        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Correo electrónico</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-todomoda w-100">Registrarse</button>
    </form>
</div>
<?php include "footer.php"; ?>
