<?php
include "sesion_usuario.php";

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $st = $con->prepare("SELECT id, nombre, password, rol FROM usuarios WHERE email = ?");
    $st->bind_param("s", $email);
    $st->execute();
    $st->bind_result($idDb, $nombreDb, $passDb, $rolDb);

    if ($st->fetch()) {
        $st->close();
        // Soporta password_hash o texto plano si creaste usuarios manuales en phpMyAdmin
        if (password_verify($password, $passDb) || $password === $passDb) {
            $_SESSION["id"] = $idDb;
            $_SESSION["id_usuario"] = $idDb;
            $_SESSION["nombre"] = $nombreDb;
            $_SESSION["rol"] = $rolDb ?: "cliente";
            setcookie("nombre", $nombreDb, time() + 86400, "/");
            setcookie("rol", $_SESSION["rol"], time() + 86400, "/");
            header("Location: index.php");
            exit;
        } else {
            $error = "Contraseña incorrecta.";
        }
    } else {
        $st->close();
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
            <input type="email" name="email" class="form-control" required placeholder="admin@todomoda.com">
        </div>
        <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Ingresar</button>
    </form>

    <div class="alert alert-light border mt-3 small">
        <strong>Acceso Admin de prueba:</strong><br>
        Email: <code>admin@todomoda.com</code><br>
        Contraseña: <code>password</code>
    </div>
</div>
<?php include "footer.php"; ?>
