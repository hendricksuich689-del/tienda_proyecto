<?php
session_start();
// Si ya está logueado, redirigir al índice
if (isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión | Almacén y Ventas</title>
    <link rel="stylesheet" href="css.css">
</head>
<body>
<header>
    <h1>Iniciar Sesión</h1>
    <p>Acceso al sistema de gestión</p>
</header>
<nav>
    <a href="index.php">Inicio</a>
    <a href="productos.php">Productos</a>
    <a href="ofertas.php">Ofertas</a>
    <a href="contacto.php">Contacto</a>
    <a href="login.php" class="active">Iniciar Sesión</a>
</nav>

<section class="section">
    <form class="login-form" action="validar.php" method="POST">
        <h2>Acceder al Sistema</h2>
        <input type="text" name="usuario" placeholder="Usuario" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <button type="submit">Ingresar</button>
        <p style="margin-top: 15px; color: #666;">
            <strong>Usuario demo:</strong> admin | <strong>Contraseña:</strong> 123
        </p>
    </form>
</section>
</body>
</html>