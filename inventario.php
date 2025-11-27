<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

require_once "conexion.php";

// PRIMERO: Agregar soporte para subir imágenes
if (isset($_POST['accion']) && $_POST['accion'] === 'agregar') {
    $nombre = $_POST['nombre'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $precio = $_POST['precio'] ?? 0;
    $stock = $_POST['stock'] ?? 0;
    $imagen = 'default.jpg'; // Valor por defecto

    // Procesar la imagen si se subió
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $nombre_archivo = uniqid() . '_' . $_FILES['imagen']['name'];
        $ruta_destino = 'imagenes/' . $nombre_archivo;
        
        // Crear carpeta si no existe
        if (!is_dir('imagenes')) {
            mkdir('imagenes', 0777, true);
        }
        
        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta_destino)) {
            $imagen = $nombre_archivo;
        }
    }

    if ($nombre !== '' && $precio >= 0 && $stock >= 0) {
        $stmt = $conn->prepare("INSERT INTO productos (nombre, descripcion, precio, stock, imagen) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdis", $nombre, $descripcion, $precio, $stock, $imagen);
        $stmt->execute();
        $stmt->close();
        header("Location: inventario.php");
        exit();
    }
}

// El resto del código permanece igual...
if (isset($_POST['accion']) && $_POST['accion'] === 'actualizar_stock') {
    $id = (int)$_POST['id'];
    $stock = (int)$_POST['stock'];

    $stmt = $conn->prepare("UPDATE productos SET stock = ? WHERE id = ?");
    $stmt->bind_param("ii", $stock, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: inventario.php");
    exit();
}

if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    
    // Obtener nombre de la imagen para eliminarla también
    $stmt = $conn->prepare("SELECT imagen FROM productos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($imagen);
    $stmt->fetch();
    $stmt->close();
    
    // Eliminar la imagen del servidor si no es la default
    if ($imagen !== 'default.jpg' && file_exists('imagenes/' . $imagen)) {
        unlink('imagenes/' . $imagen);
    }
    
    // Eliminar el producto de la base de datos
    $stmt = $conn->prepare("DELETE FROM productos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: inventario.php");
    exit();
}

$result = $conn->query("SELECT * FROM productos ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestor de inventario</title>
    <link rel="stylesheet" href="css.css">
</head>
<body>
<header>
    <h1>Gestor de inventario</h1>
    <p>Usuario: <?= htmlspecialchars($_SESSION['usuario']) ?> | <a href="logout.php">Cerrar Sesión</a></p>
</header>
<nav>
    <a href="index.php">Inicio</a>
    <a href="productos.php">Productos</a>
    <a href="inventario.php">Inventario</a>
    <a href="ventas.php">Ventas</a>
    <a href="reportes.php">Reportes</a>
</nav>
<section class="section">
    <h2>Agregar producto</h2>
    <!-- CAMBIO IMPORTANTE: agregar enctype="multipart/form-data" -->
    <form method="post" enctype="multipart/form-data" style="background: white; padding: 20px; border-radius: 8px;">
        <input type="hidden" name="accion" value="agregar">
        
        <label>Nombre:</label>
        <input type="text" name="nombre" required style="width: 100%; padding: 8px; margin: 5px 0 15px 0;">
        
        <label>Descripción:</label>
        <input type="text" name="descripcion" style="width: 100%; padding: 8px; margin: 5px 0 15px 0;">
        
        <label>Precio:</label>
        <input type="number" name="precio" step="0.01" required style="width: 100%; padding: 8px; margin: 5px 0 15px 0;">
        
        <label>Stock inicial:</label>
        <input type="number" name="stock" min="0" required style="width: 100%; padding: 8px; margin: 5px 0 15px 0;">
        
        <!-- AQUÍ AGREGASTE EL CAMPO DE IMAGEN -->
        <label>Imagen del producto:</label>
        <input type="file" name="imagen" accept="image/*" style="width: 100%; padding: 8px; margin: 5px 0 15px 0;">
        <small style="color: #666;">Formatos aceptados: JPG, PNG, GIF. Tamaño máximo: 2MB</small>
        
        <button type="submit" style="background: #ffb6c1; padding: 10px 20px; border: none; border-radius: 5px; margin-top: 10px;">Agregar Producto</button>
    </form>

    <h2>Listado de productos</h2>
    <table>
        <tr>
            <th>Imagen</th>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Actualizar stock</th>
            <th>Eliminar</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) : ?>
        <tr>
            <!-- Nueva columna para mostrar la imagen -->
            <td style="text-align: center;">
                <img src="imagenes/<?= $row['imagen'] ?>" 
                     alt="<?= htmlspecialchars($row['nombre']) ?>" 
                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px; border: 1px solid #ddd;">
            </td>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['nombre']) ?></td>
            <td><?= htmlspecialchars($row['descripcion']) ?></td>
            <td>$<?= number_format($row['precio'], 2) ?></td>
            <td><?= $row['stock'] ?></td>
            <td>
                <form method="post" style="display:inline;">
                    <input type="hidden" name="accion" value="actualizar_stock">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <input type="number" name="stock" value="<?= $row['stock'] ?>" style="width: 60px;">
                    <button type="submit" style="padding: 3px 8px; background: #ffb6c1; border: none; border-radius: 3px;">OK</button>
                </form>
            </td>
            <td>
                <a href="inventario.php?eliminar=<?= $row['id'] ?>" onclick="return confirm('¿Eliminar este producto?');" style="background: #ff6b6b; color: white; padding: 5px 10px; border-radius: 3px; text-decoration: none;">X</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</section>
</body>
</html>