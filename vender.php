<?php
require_once "conexion.php";

if (!isset($_POST['id_producto'], $_POST['cantidad'])) {
    die("Datos incompletos.");
}

$id_producto = (int)$_POST['id_producto'];
$cantidad = (int)$_POST['cantidad'];

if ($cantidad <= 0) {
    die("Cantidad no válida.");
}

$stmt = $conn->prepare("SELECT precio, stock FROM productos WHERE id = ?");
$stmt->bind_param("i", $id_producto);
$stmt->execute();
$stmt->bind_result($precio, $stock_actual);
if (!$stmt->fetch()) {
    $stmt->close();
    die("Producto no encontrado.");
}
$stmt->close();

if ($cantidad > $stock_actual) {
    die("No hay suficiente stock. Stock disponible: " . $stock_actual);
}

$total = $precio * $cantidad;

$conn->begin_transaction();

try {
    $nuevo_stock = $stock_actual - $cantidad;
    $stmt = $conn->prepare("UPDATE productos SET stock = ? WHERE id = ?");
    $stmt->bind_param("ii", $nuevo_stock, $id_producto);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("INSERT INTO ventas (producto_id, cantidad, total) VALUES (?, ?, ?)");
    $stmt->bind_param("iid", $id_producto, $cantidad, $total);
    $stmt->execute();
    $stmt->close();

    $conn->commit();

    echo "<script>alert('Venta registrada correctamente. Total: $" . number_format($total, 2) . "'); window.location.href='productos.php';</script>";
} catch (Exception $e) {
    $conn->rollback();
    die("Error al procesar la venta: " . $e->getMessage());
}
?>