<?php
session_start();
require_once "conexion.php";

// Obtener productos en oferta
$ofertas = $conn->query("
    SELECT p.*, o.descuento 
    FROM productos p 
    LEFT JOIN ofertas o ON p.id = o.producto_id 
    WHERE o.activa = true AND p.stock > 0
");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ofertas Especiales | Almacén y Ventas</title>
    <link rel="stylesheet" href="css.css">
</head>
<body>
<header>
    <h1>Ofertas Especiales</h1>
    <p>Descuentos exclusivos por tiempo limitado</p>
</header>
<nav>
    <a href="index.php">Inicio</a>
    <a href="ofertas.php" class="active">Ofertas</a>
    <a href="productos.php">Productos</a>
    <?php if(isset($_SESSION['usuario'])): ?>
        <?php if($_SESSION['rol'] === 'admin'): ?>
            <a href="admin.php">Panel Admin</a>
        <?php endif; ?>
        <a href="carrito.php">Carrito</a>
        <a href="logout.php">Cerrar Sesión (<?= $_SESSION['usuario'] ?>)</a>
    <?php else: ?>
        <a href="login.php">Iniciar Sesión</a>
        <a href="register.php">Registrarse</a>
    <?php endif; ?>
</nav>

<section class="section">
    <h2>🔥 Ofertas del Día</h2>
    
    <?php if($ofertas->num_rows > 0): ?>
    <div class="productos-grid">
        <?php while($oferta = $ofertas->fetch_assoc()): 
            $precio_original = $oferta['precio'];
            $descuento = $oferta['descuento'];
            $precio_final = $precio_original * (1 - $descuento/100);
        ?>
        <div class="producto-card">
            <img src="imagenes/<?= $oferta['imagen'] ?>" 
                 alt="<?= htmlspecialchars($oferta['nombre']) ?>" 
                 class="producto-imagen">
            <h3><?= htmlspecialchars($oferta['nombre']) ?></h3>
            <p style="color: #666; margin: 10px 0;"><?= htmlspecialchars($oferta['descripcion']) ?></p>
            
            <div class="precio-original">$<?= number_format($precio_original, 2) ?></div>
            <div class="precio-oferta">
                $<?= number_format($precio_final, 2) ?>
                <span class="descuento-badge">-<?= $descuento ?>%</span>
            </div>
            
            <p style="color: #4CAF50; margin: 5px 0;">
                <strong>Stock:</strong> <?= $oferta['stock'] ?>
            </p>
            
            <button onclick="comprarProducto(<?= $oferta['id'] ?>, <?= $precio_final ?>, '<?= htmlspecialchars($oferta['nombre']) ?>')" 
                    class="btn btn-verde" style="margin-top: 10px;">
                Comprar Ahora
            </button>
        </div>
        <?php endwhile; ?>
    </div>
    <?php else: ?>
    <div style="text-align: center; padding: 40px; background: white; border-radius: 10px;">
        <h3>No hay ofertas disponibles en este momento</h3>
        <p>Visita nuestra sección de productos para ver todos los artículos disponibles.</p>
        <a href="productos.php" class="btn">Ver Productos</a>
    </div>
    <?php endif; ?>
</section>

<!-- Modal de pago -->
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
            <button type="button" class="btn-pago" onclick="seleccionarPago('efectivo')">
                💵 Efectivo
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
    alert(`¡Pago procesado exitosamente!\nMétodo: ${metodo}\nTotal: $${productoActual.precio.toFixed(2)}`);
    cerrarModal();
    
    // Redirigir a página de agradecimiento
    setTimeout(() => {
        window.location.href = 'gracias.php';
    }, 1000);
}

function cerrarModal() {
    document.getElementById('modalPago').style.display = 'none';
    productoActual = null;
}
</script>
</body>
</html>