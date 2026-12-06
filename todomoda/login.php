<?php
include "sesion_usuario.php";

if ($sesionIniciada) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = mysqli_real_escape_string($con, trim($_POST["email"] ?? ""));
    $password = $_POST["password"] ?? "";

    $res = mysqli_query($con, "SELECT id, nombre, password, rol FROM usuarios WHERE email = '$email'");

    if ($res && ($usuario = mysqli_fetch_assoc($res))) {
        if (password_verify($password, $usuario["password"]) || $password === $usuario["password"]) {
            $_SESSION["id"] = (int)$usuario["id"];
            $_SESSION["id_usuario"] = (int)$usuario["id"];
            $_SESSION["nombre"] = $usuario["nombre"];
            $_SESSION["rol"] = $usuario["rol"] ?: "cliente";
            unset($_SESSION["id_carrito"]);

            header("Location: index.php");
            exit;
        } else {
            $error = "Contraseña incorrecta.";
        }
    } else {
        $error = "No existe un usuario con ese correo.";
    }
}

$tituloPagina = "Iniciar sesión - TODOMODA";
include "header.php";
?>
<div class="container mt-4" style="max-width: 480px;">
    <h2 class="titulo">Iniciar sesión</h2>
    <?php if ($error !== ""): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post" action="login.php" class="bg-white p-4 border rounded">
        <div class="mb-3">
            <label class="form-label">Correo electrónico</label>
            <input type="email" name="email" class="form-control" required placeholder="maria@todomoda.com">
        </div>
        <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-todomoda w-100">Ingresar</button>
        <div class="text-center mt-3">
            <a href="cambiar_password.php" class="small">¿Olvidaste tu contraseña? Actualizar contraseña</a>
        </div>
    </form>

    <div class="alert alert-light border mt-3 small">
        <strong>Usuarios de prueba en BD:</strong><br>
        Admin: <code>admin@todomoda.com</code> / <code>admin123</code><br>
        Cliente María: <code>maria@todomoda.com</code> / <code>maria123</code>
    </div>
</div>
<?php include "footer.php"; ?>
