<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio | Almacén y Ventas</title>
    <link rel="stylesheet" href="css.css">
</head>
<body>
<header>
    <h1>Almacén y Ventas</h1>
    <p>Los mejores productos al mejor precio</p>
</header>
<nav>
    <a href="index.php" class="active">Inicio</a>
    <a href="ofertas.php">Ofertas</a>
    <a href="productos.php">Productos</a>
    <?php if(isset($_SESSION['usuario'])): ?>
        <!-- Verificación SEGURA del rol -->
        <?php if(isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
            <a href="admin.php">Panel Admin</a>
            <a href="inventario.php">Inventario</a>
            <a href="ventas.php">Ventas</a>
            <a href="reportes.php">Reportes</a>
        <?php else: ?>
            <!-- Opciones para clientes -->
            <a href="carrito.php">Carrito</a>
            <a href="mis_compras.php">Mis Compras</a>
        <?php endif; ?>
        <a href="logout.php">Cerrar Sesión (<?= $_SESSION['usuario'] ?>)</a>
    <?php else: ?>
        <a href="login.php">Iniciar Sesión</a>
        <a href="register.php">Registrarse</a>
    <?php endif; ?>
</nav>

<div class="hero">
    ¡Bienvenido a nuestra tienda online!
</div>

<section class="section">
    <h2>Productos Destacados</h2>
    <?php
    require_once "conexion.php";
    $productos = $conn->query("SELECT * FROM productos WHERE stock > 0 ORDER BY RAND() LIMIT 6");
    ?>
    
    <?php if($productos->num_rows > 0): ?>
    <div class="productos-grid">
        <?php while($producto = $productos->fetch_assoc()): ?>
        <div class="producto-card">
            <img src="imagenes/<?= $producto['imagen'] ?>" 
                 alt="<?= htmlspecialchars($producto['nombre']) ?>" 
                 class="producto-imagen"
                 onerror="this.src='imagenes/default.jpg'">
            <h3><?= htmlspecialchars($producto['nombre']) ?></h3>
            <p style="color: #666; margin: 10px 0;"><?= htmlspecialchars($producto['descripcion']) ?></p>
            <div class="precio-oferta">$<?= number_format($producto['precio'], 2) ?></div>
            <p style="color: #4CAF50; margin: 5px 0;">
                <strong>Stock:</strong> <?= $producto['stock'] ?>
            </p>
            
            <?php if(isset($_SESSION['usuario'])): ?>
                <button onclick="comprarProducto(<?= $producto['id'] ?>, <?= $producto['precio'] ?>, '<?= htmlspecialchars($producto['nombre']) ?>')" 
                        class="btn" style="margin-top: 10px;">
                    Comprar Ahora
                </button>
            <?php else: ?>
                <a href="login.php" class="btn" style="margin-top: 10px;">
                    Iniciar Sesión para Comprar
                </a>
            <?php endif; ?>
        </div>
        <?php endwhile; ?>
    </div>
    <?php else: ?>
    <div style="text-align: center; padding: 40px; background: white; border-radius: 10px;">
        <h3>No hay productos disponibles</h3>
        <p>Próximamente tendremos nuevos productos en stock.</p>
    </div>
    <?php endif; ?>
</section>

<!-- Modal de pago (solo para clientes) -->
<div id="modalPago" class="modal-pago">
    <div class="modal-contenido">
        <h2>Finalizar Compra</h2>
        <div id="infoProducto" style="margin: 15px 0; padding: 15px; background: #f9f9f9; border-radius: 8px;"></div>
        
        <h3>Selecciona método de pago:</h3>
        <div class="metodo-pago">
            <button type="button" class="btn-pago" onclick="seleccionarPago('transferencia')">
                💳 Transferencia
            </button>
            <button type="button" class="btn-pago" onclick="seleccionarPago('tarjeta')">
                💳 Tarjeta
            </button>
        </div>
        
        <form id="formPago" style="margin-top: 20px;">
            <input type="hidden" id="productoId">
            <input type="hidden" id="metodoPago">
            <input type="hidden" id="precioFinal">
            
            <div id="camposTarjeta" style="display: none;">
                <input type="text" placeholder="Número de tarjeta" style="width: 100%; margin: 5px 0;">
                <input type="text" placeholder="Nombre en la tarjeta" style="width: 100%; margin: 5px 0;">
                <div style="display: flex; gap: 10px;">
                    <input type="text" placeholder="MM/AA" style="flex: 1;">
                    <input type="text" placeholder="CVV" style="width: 80px;">
                </div>
            </div>
            
            <div id="camposTransferencia" style="display: none;">
                <p><strong>Datos para transferencia:</strong></p>
                <p>Banco: Mi Banco<br>
                   CLABE: 123456789012345678<br>
                   Beneficiario: Almacén y Ventas</p>
            </div>
            
            <button type="button" onclick="procesarPago()" class="btn" style="width: 100%; margin-top: 15px;">
                Confirmar Pago
            </button>
        </form>
        
        <button onclick="cerrarModal()" style="width: 100%; margin-top: 10px;" class="btn btn-secondary">
            Cancelar
        </button>
    </div>
</div>

<script>
let productoActual = null;

function comprarProducto(id, precio, nombre) {
    productoActual = {id, precio, nombre};
    document.getElementById('productoId').value = id;
    document.getElementById('precioFinal').value = precio;
    document.getElementById('infoProducto').innerHTML = `
        <strong>Producto:</strong> ${nombre}<br>
        <strong>Total a pagar:</strong> $${precio.toFixed(2)}
    `;
    document.getElementById('modalPago').style.display = 'flex';
}

function seleccionarPago(metodo) {
    // Remover selección anterior
    document.querySelectorAll('.btn-pago').forEach(btn => {
        btn.classList.remove('seleccionado');
    });
    
    // Seleccionar nuevo método
    event.target.classList.add('seleccionado');
    document.getElementById('metodoPago').value = metodo;
    
    // Mostrar campos específicos
    document.getElementById('camposTarjeta').style.display = 
        (metodo === 'tarjeta') ? 'block' : 'none';
    document.getElementById('camposTransferencia').style.display = 
        (metodo === 'transferencia') ? 'block' : 'none';
}

function procesarPago() {
    const metodo = document.getElementById('metodoPago').value;
    if (!metodo) {
        alert('Por favor selecciona un método de pago');
        return;
    }
    
    // Simular procesamiento de pago
    const formData = new FormData();
    formData.append('producto_id', productoActual.id);
    formData.append('metodo_pago', metodo);
    formData.append('precio', productoActual.precio);
    
    fetch('procesar_compra.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(`¡Pago procesado exitosamente!\nMétodo: ${metodo}\nTotal: $${productoActual.precio.toFixed(2)}`);
            cerrarModal();
            window.location.href = 'gracias.php';
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        alert('Error al procesar el pago');
    });
}

function cerrarModal() {
    document.getElementById('modalPago').style.display = 'none';
    productoActual = null;
}
</script>
</body>
</html>