<?php
session_start();
require_once "conexion.php";

$result = $conn->query("SELECT * FROM productos WHERE stock > 0 ORDER BY nombre ASC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Venta de Productos | Almacén y Ventas</title>
    <link rel="stylesheet" href="css.css">
</head>
<body>
<header>
    <h1>Venta de Productos</h1>
    <p>Realiza ventas y el stock se actualizará automáticamente</p>
</header>
<nav>
    <a href="index.php">Inicio</a>
    <a href="productos.php" class="active">Productos</a>
    <a href="ofertas.php">Ofertas</a>
    <a href="contacto.php">Contacto</a>
    <a href="inventario.php">Inventario</a>
    <a href="ventas.php">Ventas</a>
    <a href="reportes.php">Reportes</a>
    <?php if(isset($_SESSION['usuario'])): ?>
        <a href="logout.php">Cerrar Sesión (<?= $_SESSION['usuario'] ?>)</a>
    <?php else: ?>
        <a href="login.php">Iniciar Sesión</a>
    <?php endif; ?>
</nav>

<section class="section">
    <?php if($result->num_rows > 0): ?>
    <table>
        <tr>
            <th>Imagen</th>
            <th>Producto</th>
            <th>Descripción</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Cantidad a vender</th>
            <th>Acción</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) : ?>
        <tr>
            <td style="text-align: center;">
                <img src="imagenes/<?= $row['imagen'] ?>" 
                     alt="<?= htmlspecialchars($row['nombre']) ?>" 
                     class="imagen-miniatura">
            </td>
            <td><?= htmlspecialchars($row['nombre']) ?></td>
            <td><?= htmlspecialchars($row['descripcion']) ?></td>
            <td>$<?= number_format($row['precio'], 2) ?></td>
            <td>
                <?php if($row['stock'] < 10): ?>
                    <span style="color: red; font-weight: bold;"><?= $row['stock'] ?> (Bajo)</span>
                <?php else: ?>
                    <?= $row['stock'] ?>
                <?php endif; ?>
            </td>
            <td>
                <form action="vender.php" method="post" style="display: flex; gap: 5px; align-items: center;">
                    <input type="hidden" name="id_producto" value="<?= $row['id'] ?>">
                    <input type="number" name="cantidad" min="1" max="<?= $row['stock'] ?>" 
                           required style="width: 80px; padding: 5px;">
            </td>
            <td>
                    <button type="submit" class="btn">Vender</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <?php else: ?>
    <div style="text-align: center; padding: 40px; background: white; border-radius: 10px;">
        <h3>No hay productos disponibles para venta</h3>
        <p>El stock de todos los productos está agotado.</p>
        <a href="inventario.php" class="btn">Gestionar Inventario</a>
    </div>
    <?php endif; ?>
</section>
</body>
</html>