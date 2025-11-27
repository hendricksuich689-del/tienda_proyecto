<?php
session_start();
require_once "conexion.php";

if ($_POST) {
    $usuario = $_POST['usuario'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $stmt = $conn->prepare("SELECT id, usuario, password, rol FROM usuarios WHERE usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $usuario_db, $password_db, $rol_db);
        $stmt->fetch();
        
        if ($password === $password_db) {
            $_SESSION['usuario_id'] = $id;
            $_SESSION['usuario'] = $usuario_db;
            $_SESSION['rol'] = $rol_db; // ← ESTA LÍNEA FALTABA
            
            // Redirigir según el rol
            if ($rol_db === 'admin') {
                header("Location: admin.php");
            } else {
                header("Location: index.php");
            }
            exit();
        } else {
            echo "<script>alert('Contraseña incorrecta'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Usuario no encontrado'); window.history.back();</script>";
    }
    
    $stmt->close();
}
?>