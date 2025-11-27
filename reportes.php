<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

require_once "conexion.php";

// Obtener estadísticas
$total_productos = $conn->query("SELECT COUNT(*) as total FROM productos")->fetch_assoc()['total'];
$total_ventas = $conn->query("SELECT COUNT(*) as total FROM ventas")->fetch_assoc()['total'];
$ingresos_totales = $conn->query("SELECT SUM(total) as total FROM ventas")->fetch_assoc()['total'];
$ingresos_totales = $ingresos_totales ? $ingresos_totales : 0;

// Productos más vendidos
$productos_vendidos = $conn->query("
    SELECT p.nombre, SUM(v.cantidad) as total_vendido 
    FROM ventas v 
    JOIN productos p ON v.producto_id = p.id 
    GROUP BY p.id 
    ORDER BY total_vendido DESC 
    LIMIT 5
");

// Ventas por mes
$ventas_mes = $conn->query("
    SELECT DATE_FORMAT(fecha, '%Y-%m') as mes, SUM(total) as total 
    FROM ventas 
    GROUP BY mes 
    ORDER BY mes DESC 
    LIMIT 6
");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reportes | Almacén y Ventas</title>
    <link rel="stylesheet" href="css.css">
</head>
<body>
<header>
    <h1>Reportes del Sistema</h1>
    <p>Estadísticas completas de ventas e inventario</p>
</header>
<nav>
    <a href="index.php">Inicio</a>
    <a href="productos.php">Productos</a>
    <a href="inventario.php">Inventario</a>
    <a href="ventas.php">Ventas</a>
    <a href="reportes.php" class="active">Reportes</a>
    <a href="logout.php">Cerrar Sesión</a>
</nav>

<section class="section">
    <h2>Estadísticas Generales</h2>
    
    <div class="reportes-container">
        <div class="reporte-card">
            <h3>Total Productos</h3>
            <p style="font-size: 2.5rem; color: var(--rosa-fuerte);"><?= $total_productos ?></p>
        </div>
        
        <div class="reporte-card">
            <h3>Total Ventas</h3>
            <p style="font-size: 2.5rem; color: var(--rosa-fuerte);"><?= $total_ventas ?></p>
        </div>
        
        <div class="reporte-card">
            <h3>Ingresos Totales</h3>
            <p style="font-size: 2.5rem; color: var(--rosa-fuerte);">$<?= number_format($ingresos_totales, 2) ?></p>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 30px;">
        <!-- Productos más vendidos -->
        <div class="reporte-card">
            <h3>Productos Más Vendidos</h3>
            <table>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad Vendida</th>
                </tr>
                <?php while ($row = $productos_vendidos->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['nombre']) ?></td>
                    <td style="text-align: center;"><?= $row['total_vendido'] ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>

        <!-- Ventas por mes -->
        <div class="reporte-card">
            <h3>Ventas por Mes</h3>
            <table>
                <tr>
                    <th>Mes</th>
                    <th>Total</th>
                </tr>
                <?php while ($row = $ventas_mes->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['mes'] ?></td>
                    <td>$<?= number_format($row['total'], 2) ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>

    <!-- Reporte de stock bajo -->
    <div style="margin-top: 30px;">
        <h3>Productos con Stock Bajo</h3>
        <?php
        $stock_bajo = $conn->query("SELECT * FROM productos WHERE stock < 10 ORDER BY stock ASC");
        if ($stock_bajo->num_rows > 0): ?>
        <table>
            <tr>
                <th>Producto</th>
                <th>Stock Actual</th>
                <th>Precio</th>
            </tr>
            <?php while ($row = $stock_bajo->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['nombre']) ?></td>
                <td style="color: red; font-weight: bold;"><?= $row['stock'] ?></td>
                <td>$<?= number_format($row['precio'], 2) ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
        <?php else: ?>
        <p style="text-align: center; padding: 20px; background: var(--rosa-claro); border-radius: 10px;">
            ✅ Todo el stock está en niveles adecuados
        </p>
        <?php endif; ?>
    </div>

    <!-- Botón para imprimir reporte -->
    <div style="text-align: center; margin-top: 30px;">
        <button onclick="window.print()" class="btn">📄 Imprimir Reporte</button>
        <a href="exportar_reporte.php" class="btn">📊 Exportar a Excel</a>
    </div>
</section>
</body>
</html>