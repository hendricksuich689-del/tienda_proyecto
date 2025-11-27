<?php
session_start();
require_once "conexion.php";

$sql = "SELECT v.id, p.nombre, p.descripcion, v.cantidad, v.total, v.fecha
        FROM ventas v
        INNER JOIN productos p ON v.producto_id = p.id
        ORDER BY v.fecha DESC";
$result = $conn->query($sql);

// Calcular totales
$total_ventas = $conn->query("SELECT COUNT(*) as total FROM ventas")->fetch_assoc()['total'];
$ingresos_totales = $conn->query("SELECT SUM(total) as total FROM ventas")->fetch_assoc()['total'];
$ingresos_totales = $ingresos_totales ? $ingresos_totales : 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial de Ventas | Almacén y Ventas</title>
    <link rel="stylesheet" href="css.css">
</head>
<body>
<header>
    <h1>Historial de Ventas</h1>
    <p>Registro completo de todas las transacciones</p>
</header>
<nav>
    <a href="index.php">Inicio</a>
    <a href="productos.php">Productos</a>
    <a href="ofertas.php">Ofertas</a>
    <a href="contacto.php">Contacto</a>
    <a href="inventario.php">Inventario</a>
    <a href="ventas.php" class="active">Ventas</a>
    <a href="reportes.php">Reportes</a>
    <?php if(isset($_SESSION['usuario'])): ?>
        <a href="logout.php">Cerrar Sesión (<?= $_SESSION['usuario'] ?>)</a>
    <?php else: ?>
        <a href="login.php">Iniciar Sesión</a>
    <?php endif; ?>
</nav>

<section class="section">
    <!-- Resumen de ventas -->
    <div class="reportes-container">
        <div class="reporte-card">
            <h3>Total de Ventas</h3>
            <p style="font-size: 2.5rem; color: var(--rosa-fuerte);"><?= $total_ventas ?></p>
        </div>
        <div class="reporte-card">
            <h3>Ingresos Totales</h3>
            <p style="font-size: 2.5rem; color: var(--rosa-fuerte);">$<?= number_format($ingresos_totales, 2) ?></p>
        </div>
    </div>

    <h2>Detalle de Ventas</h2>
    <?php if($result->num_rows > 0): ?>
    <table>
        <tr>
            <th>ID Venta</th>
            <th>Producto</th>
            <th>Descripción</th>
            <th>Cantidad</th>
            <th>Total</th>
            <th>Fecha</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) : ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['nombre']) ?></td>
            <td><?= htmlspecialchars($row['descripcion']) ?></td>
            <td><?= $row['cantidad'] ?></td>
            <td>$<?= number_format($row['total'], 2) ?></td>
            <td><?= $row['fecha'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <?php else: ?>
    <div style="text-align: center; padding: 40px; background: white; border-radius: 10px;">
        <h3>No hay ventas registradas</h3>
        <p>Realiza tu primera venta en la sección de productos.</p>
        <a href="productos.php" class="btn">Ir a Productos</a>
    </div>
    <?php endif; ?>
</section>
</body>
</html>