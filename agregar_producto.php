<?php
require_once "conexion.php";

if ($_POST) {
    $nombre = $_POST['nombre'] ?? '';
    $precio = $_POST['precio'] ?? 0;
    $stock = $_POST['stock'] ?? 0;
    
    if ($nombre && $precio > 0) {
        $stmt = $conn->prepare("INSERT INTO productos (nombre, precio, stock) VALUES (?, ?, ?)");
        $stmt->bind_param("sdi", $nombre, $precio, $stock);
        
        if ($stmt->execute()) {
            echo "<script>alert('Producto agregado correctamente'); window.location.href='inventario.php';</script>";
        } else {
            echo "<script>alert('Error al agregar producto'); window.history.back();</script>";
        }
        $stmt->close();
    } else {
        echo "<script>alert('Datos incompletos'); window.history.back();</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Producto</title>
    <link rel="stylesheet" href="css.css">
</head>
<body>
<header>
    <h1>Agregar Producto</h1>
</header>
<nav>
    <a href="index.php">Inicio</a>
    <a href="productos.php">Productos</a>
    <a href="inventario.php">Inventario</a>
</nav>
<section class="section">
    <form method="POST" style="max-width: 400px; margin: 0 auto;">
        <input type="text" name="nombre" placeholder="Nombre del producto" required style="width: 100%; padding: 10px; margin: 5px 0;">
        <input type="number" name="precio" placeholder="Precio" step="0.01" required style="width: 100%; padding: 10px; margin: 5px 0;">
        <input type="number" name="stock" placeholder="Stock" required style="width: 100%; padding: 10px; margin: 5px 0;">
        <button type="submit" style="width: 100%; padding: 10px; background: #ffb6c1; border: none; border-radius: 5px;">Guardar Producto</button>
    </form>
</section>
</body>
</html>