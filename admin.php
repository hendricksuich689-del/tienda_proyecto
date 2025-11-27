<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header("Location: login.php");
    exit();
}

require_once "conexion.php";

// Procesar venta en efectivo
if (isset($_POST['accion']) && $_POST['accion'] === 'venta_efectivo') {
    $producto_id = (int)$_POST['producto_id'];
    $cantidad = (int)$_POST['cantidad'];
    
    // Obtener producto
    $stmt = $conn->prepare("SELECT precio, stock FROM productos WHERE id = ?");
    $stmt->bind_param("i", $producto_id);
    $stmt->execute();
    $stmt->bind_result($precio, $stock);
    $stmt->fetch();
    $stmt->close();
    
    if ($cantidad <= $stock) {
        $total = $precio * $cantidad;
        
        // Actualizar stock y registrar venta
        $nuevo_stock = $stock - $cantidad;
        $stmt = $conn->prepare("UPDATE productos SET stock = ? WHERE id = ?");
        $stmt->bind_param("ii", $nuevo_stock, $producto_id);
        $stmt->execute();
        $stmt->close();
        
        // Registrar venta
        $stmt = $conn->prepare("INSERT INTO ventas (producto_id, cantidad, total, metodo_pago) VALUES (?, ?, ?, 'efectivo')");
        $stmt->bind_param("iid", $producto_id, $cantidad, $total);
        $stmt->execute();
        $venta_id = $stmt->insert_id;
        $stmt->close();
        
        $ticket_generado = $venta_id;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administración</title>
    <link rel="stylesheet" href="css.css">
</head>
<body>
<header>
    <h1>Panel de Administración</h1>
    <p>Bienvenido, <?= $_SESSION['usuario'] ?></p>
</header>
<nav>
    <a href="index.php">Inicio</a>
    <a href="admin.php" class="active">Panel Admin</a>
    <a href="inventario.php">Inventario</a>
    <a href="ventas.php">Ventas</a>
    <a href="reportes.php">Reportes</a>
    <a href="logout.php">Cerrar Sesión</a>
</nav>

<section class="section">
    <div class="reportes-container">
        <div class="reporte-card">
            <h3>Venta Rápida</h3>
            <form method="POST" style="text-align: left;">
                <input type="hidden" name="accion" value="venta_efectivo">
                <select name="producto_id" required style="width: 100%; padding: 8px; margin: 5px 0;">
                    <option value="">Seleccionar producto</option>
                    <?php
                    $productos = $conn->query("SELECT * FROM productos WHERE stock > 0 ORDER BY nombre");
                    while($p = $productos->fetch_assoc()): ?>
                    <option value="<?= $p['id'] ?>">
                        <?= $p['nombre'] ?> - $<?= $p['precio'] ?> (Stock: <?= $p['stock'] ?>)
                    </option>
                    <?php endwhile; ?>
                </select>
                <input type="number" name="cantidad" placeholder="Cantidad" min="1" required 
                       style="width: 100%; padding: 8px; margin: 5px 0;">
                <button type="submit" class="btn btn-verde" style="width: 100%;">Realizar Venta</button>
            </form>
        </div>
        
        <div class="reporte-card">
            <h3>Acciones Rápidas</h3>
            <a href="inventario.php" class="btn" style="display: block; margin: 5px 0;">Gestionar Inventario</a>
            <a href="gestion_ofertas.php" class="btn" style="display: block; margin: 5px 0;">Gestionar Ofertas</a>
            <a href="ventas.php" class="btn" style="display: block; margin: 5px 0;">Ver Ventas</a>
        </div>
    </div>

    <?php if(isset($ticket_generado)): ?>
    <div class="ticket" id="ticketVenta">
        <div class="ticket-header">
            <h3>ALMACÉN Y VENTAS</h3>
            <p>Ticket #<?= $ticket_generado ?></p>
        </div>
        <p><strong>Fecha:</strong> <?= date('d/m/Y H:i:s') ?></p>
        <p><strong>Método:</strong> Efectivo</p>
        <p><strong>Total:</strong> $<?= number_format($total, 2) ?></p>
        <p><strong>Atendido por:</strong> <?= $_SESSION['usuario'] ?></p>
        <div style="text-align: center; margin-top: 15px; border-top: 1px dashed #ccc; padding-top: 10px;">
            <p>¡Gracias por su compra!</p>
        </div>
    </div>
    <button onclick="imprimirTicket()" class="btn" style="margin: 10px;">🖨️ Imprimir Ticket</button>
    <?php endif; ?>
</section>

<script>
function imprimirTicket() {
    const ticket = document.getElementById('ticketVenta').innerHTML;
    const ventana = window.open('', '_blank');
    ventana.document.write(`
        <html>
            <head><title>Ticket de Venta</title></head>
            <body>${ticket}</body>
        </html>
    `);
    ventana.print();
    ventana.close();
}
</script>
</body>
</html>