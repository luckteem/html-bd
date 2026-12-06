<?php
include "sesion_usuario.php";

$error = "";
$exito = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = mysqli_real_escape_string($con, trim($_POST["email"] ?? ""));
    $nuevaPass = mysqli_real_escape_string($con, $_POST["nueva_password"] ?? "");
    $confirmarPass = $_POST["confirmar_password"] ?? "";

    // Valida que tenga al menos 4 caracteres y que ambos campos coincidan
    if ($email === "" || strlen($nuevaPass) < 4) {
        $error = "Ingresá tu correo y una nueva contraseña de al menos 4 caracteres.";
    } elseif ($nuevaPass !== $confirmarPass) {
        $error = "Las contraseñas nuevas no coinciden.";
    } else {
        // Busca si existe una cuenta con ese correo
        $res = mysqli_query($con, "SELECT id FROM usuarios WHERE email = '$email'");
        if ($res && mysqli_num_rows($res) > 0) {
            // Actualiza el campo 'password' en la fila de ese usuario
            mysqli_query($con, "UPDATE usuarios SET password = '$nuevaPass' WHERE email = '$email'");
            $exito = "Contraseña actualizada correctamente.";
        } else {
            $error = "No existe ninguna cuenta con ese correo electrónico.";
        }
    }
}

$tituloPagina = "Actualizar contraseña - TODOMODA";
include "header.php";
?>
<div class="container mt-4" style="max-width: 480px;">
    <h2 class="titulo">Actualizar contraseña</h2>

    <?php if ($error !== ""): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if ($exito !== ""): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($exito); ?>
            <?php if (!$sesionIniciada): ?>
                <a href="login.php" class="alert-link">Iniciar sesión ahora</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="cambiar_password.php" class="bg-white p-4 border rounded">
        <div class="mb-3">
            <label class="form-label">Correo electrónico de la cuenta</label>
            <input type="email" name="email" class="form-control" required placeholder="maria@todomoda.com">
        </div>
        <div class="mb-3">
            <label class="form-label">Nueva contraseña</label>
            <input type="password" name="nueva_password" class="form-control" required minlength="4">
        </div>
        <div class="mb-3">
            <label class="form-label">Confirmar nueva contraseña</label>
            <input type="password" name="confirmar_password" class="form-control" required minlength="4">
        </div>
        <button type="submit" class="btn btn-todomoda w-100">Actualizar contraseña</button>
    </form>

    <div class="text-center mt-3">
        <!-- Si ya estaba logueado vuelve a index.php; si no, vuelve a login.php -->
        <a href="<?php echo $sesionIniciada ? "index.php" : "login.php"; ?>" class="btn btn-outline-secondary btn-sm">&larr; Volver</a>
    </div>
</div>
<?php include "footer.php"; ?>
