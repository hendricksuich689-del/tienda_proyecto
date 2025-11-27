<?php
session_start();
require_once "conexion.php";

header('Content-Type: application/json');

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'cliente') {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit();
}

if ($_POST) {
    $producto_id = (int)$_POST['producto_id'];
    $metodo_pago = $_POST['metodo_pago'];
    $precio = (float)$_POST['precio'];
    
    // Verificar stock
    $stmt = $conn->prepare("SELECT stock FROM productos WHERE id = ?");
    $stmt->bind_param("i", $producto_id);
    $stmt->execute();
    $stmt->bind_result($stock);
    $stmt->fetch();
    $stmt->close();
    
    if ($stock < 1) {
        echo json_encode(['success' => false, 'message' => 'Producto agotado']);
        exit();
    }
    
    // Registrar la compra (simulación)
    $stmt = $conn->prepare("INSERT INTO ventas (producto_id, cantidad, total, metodo_pago, estado) VALUES (?, 1, ?, ?, 'completada')");
    $stmt->bind_param("ids", $producto_id, $precio, $metodo_pago);
    
    if ($stmt->execute()) {
        // Actualizar stock
        $nuevo_stock = $stock - 1;
        $stmt2 = $conn->prepare("UPDATE productos SET stock = ? WHERE id = ?");
        $stmt2->bind_param("ii", $nuevo_stock, $producto_id);
        $stmt2->execute();
        $stmt2->close();
        
        echo json_encode(['success' => true, 'message' => 'Compra realizada']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al procesar compra']);
    }
    
    $stmt->close();
}
?>