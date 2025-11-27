<?php
session_start();
require_once "conexion.php";

if ($_POST) {
    $usuario = trim($_POST['usuario']);
    $password = trim($_POST['password']);
    $confirmar = trim($_POST['confirmar_password']);

    if ($password !== $confirmar) {
        $error = "Las contraseñas no coinciden";
    } else {
        // Verificar si el usuario ya existe
        $stmt = $conn->prepare("SELECT id FROM usuarios WHERE usuario = ?");
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        
        if ($stmt->get_result()->num_rows > 0) {
            $error = "El usuario ya existe";
        } else {
            // Crear nuevo usuario como cliente
            $stmt = $conn->prepare("INSERT INTO usuarios (usuario, password, rol) VALUES (?, ?, 'cliente')");
            $stmt->bind_param("ss", $usuario, $password);
            
            if ($stmt->execute()) {
                $_SESSION['usuario'] = $usuario;
                $_SESSION['rol'] = 'cliente';
                header("Location: index.php");
                exit();
            } else {
                $error = "Error al crear la cuenta";
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrarse | Almacén y Ventas</title>
    <link rel="stylesheet" href="css.css">
</head>
<body>
<header>
    <h1>Crear Cuenta</h1>
    <p>Regístrate para realizar compras</p>
</header>
<nav>
    <a href="index.php">Inicio</a>
    <a href="ofertas.php">Ofertas</a>
    <a href="login.php">Iniciar Sesión</a>
    <a href="register.php" class="active">Registrarse</a>
</nav>

<section class="section">
    <div class="login-form">
        <h2>Crear Cuenta</h2>
        <?php if(isset($error)): ?>
            <div style="background: #ffebee; color: #c62828; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                <?= $error ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <input type="text" name="usuario" placeholder="Usuario" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <input type="password" name="confirmar_password" placeholder="Confirmar Contraseña" required>
            <button type="submit" class="btn">Registrarse</button>
        </form>
        
        <p style="margin-top: 15px; text-align: center;">
            ¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a>
        </p>
    </div>
</section>
</body>
</html>