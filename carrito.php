<?php
session_start();

// Inicializa el carrito si no existe
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// 1. Lógica para ELIMINAR un producto
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'remove') {
    $product_id = (int)$_POST['product_id'];
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
    }
    // Redirecciona para evitar re-envío del formulario
    header('Location: carrito.php');
    exit();
}

// 2. Lógica para ACTUALIZAR la cantidad (Aumentar/Disminuir)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $product_id = $_POST['product_id'];
    $new_quantity = (int)$_POST['quantity']; // Asegura que es un número entero

    if ($new_quantity <= 0) {
        // Si la cantidad es 0 o menos, elimina el producto
        unset($_SESSION['cart'][$product_id]);
    } elseif (isset($_SESSION['cart'][$product_id])) {
        // Si el producto existe y la cantidad es válida, actualiza
        $_SESSION['cart'][$product_id]['quantity'] = $new_quantity;
    }
    
    // Redirecciona para evitar re-envío del formulario
    header('Location: carrito.php');
    exit();
}

// 3. Lógica para AÑADIR productos (viene de pasteles.php)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    // Asegúrate de que el precio también se obtiene y se guarda correctamente
    $price = isset($_POST['price']) ? (float)$_POST['price'] : 0.00; 
    $quantity = 1; // Siempre añade 1

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = array(
            'name' => $product_name,
            'quantity' => $quantity,
            'price' => $price // Se guarda el precio aquí
        );
    }
    // Redirecciona al carrito después de añadir
    header('Location: carrito.php'); 
    exit();
}


// Función para calcular el total
function calculate_total() {
    $total = 0;
    
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            // Usa el precio guardado en el array de sesión
            $price = isset($item['price']) ? $item['price'] : 0.00;
            $total += $item['quantity'] * $price;
        }
    }
    return number_format($total, 2);
}

?>

<?php include 'includes/header.php'; ?>
<body>

    <main>
        
        <?php
        // 🚨 LÓGICA DE CONFIRMACIÓN DE COMPRA 🚨
        if (isset($_SESSION['compra_exitosa']) && $_SESSION['compra_exitosa'] === true) {
            echo '<div style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 20px; text-align: center; border-radius: 8px; max-width: 900px; margin: 40px auto;">';
            echo '<h1>¡🎉 Compra Realizada con Éxito! 🎉</h1>';
            echo '<p>Tu pedido ha sido procesado. Recibirás un correo electrónico de confirmación con los detalles.</p>';
            echo '<a href="pasteles.php" style="color: #155724; font-weight: bold; text-decoration: none;">Explora más pasteles</a>';
            echo '</div>';
            
            // ELIMINAR LA BANDERA para que el mensaje no aparezca en futuras recargas
            unset($_SESSION['compra_exitosa']);
        }
        ?>

        <?php if (!isset($_SESSION['compra_exitosa'])): ?>
            <div id="cart-list-container" class="cart-container">
                <h1>🛒 Tu Carrito de Compras</h1>

                <?php if (empty($_SESSION['cart'])): ?>
                    <p>Tu carrito está vacío. ¡Mira nuestros <a href="pasteles.php">pasteles</a>!</p>
                <?php else: ?>
                    
                    <?php foreach ($_SESSION['cart'] as $id => $item): ?>
                        <div class="cart-item">
                            <span class="cart-item-name"><?php echo htmlspecialchars($item['name']); ?></span>

                            <form action="carrito.php" method="POST" class="quantity-controls">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($id); ?>">
                                
                                <button type="button" onclick="this.form.quantity.value = Math.max(1, parseInt(this.form.quantity.value) - 1); this.form.submit();">-</button>
                                
                                <input type="number" name="quantity" value="<?php echo htmlspecialchars($item['quantity']); ?>" min="1" class="quantity-input" readonly>
                                
                                <button type="button" onclick="this.form.quantity.value = parseInt(this.form.quantity.value) + 1; this.form.submit();">+</button>
                                
                            </form>

                            <form action="carrito.php" method="POST">
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($id); ?>">
                                <button type="submit" class="remove-btn">Eliminar ❌</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                    
                    <div class="cart-summary">
                        <a href="pasteles.php" class="ir-carrito-btn inline-style-1-8d771006">Seguir Comprando</a>
                        <span class="cart-total">Total: $<?php echo calculate_total(); ?></span>
                        <button id="checkout-btn" class="ubicanos-button">Finalizar Compra</button> 
                    </div>

                <?php endif; ?>
            </div> 

            <?php if (!empty($_SESSION['cart'])): // Solo muestra el formulario si hay productos en el carrito (para evitar errores) ?>
            <div id="checkout-form-container" class="inline-style-2-f2892a2e cart-container">
                <h2>Datos de Envío y Pago</h2>
                <form action="procesar_pedido.php" method="POST" id="checkout-form">
                    
                    <h3>1. Información de Contacto</h3>
                    <label for="nombre">Nombre Completo:</label>
                    <input type="text" id="nombre" name="nombre" required>
                    
                    <label for="dni">DNI / Identificación:</label>
                    <input type="text" id="dni" name="dni" required>

                    <label for="telefono">Teléfono:</label>
                    <input type="tel" id="telefono" name="telefono" required>

                    <h3>2. Dirección de Envío</h3>
                    <label for="direccion">Dirección:</label>
                    <input type="text" id="direccion" name="direccion" required>

                    <label for="ciudad">Ciudad / Localidad:</label>
                    <input type="text" id="ciudad" name="ciudad" required>
                    
                    <h3>3. Datos de Pago</h3>
                    <p>Total a Pagar: <strong class="inline-style-3-4235bca8">$<?php echo calculate_total(); ?></strong></p>
                    
                    <label for="tarjeta">Número de Tarjeta:</label>
                    <input type="text" id="tarjeta" name="tarjeta" placeholder="XXXX XXXX XXXX XXXX" required>

                    <label for="vencimiento">Fecha Vencimiento:</label>
                    <input type="text" id="vencimiento" name="vencimiento" placeholder="MM/AA" required>

                    <label for="cvv">CVV:</label>
                    <input type="text" id="cvv" name="cvv" required class="inline-style-4-d4260d2a">
                    
                    <br><br>
                    
                    <button type="submit" class="ubicanos-button inline-style-5-32f3681e">Pagar y Enviar Pedido</button>
                </form>
            </div>
            <?php endif; ?>
        <?php endif; // Fin del if que oculta todo si la compra fue exitosa ?>
    </main>
<?php include 'includes/footer.php'; ?>
</body>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const checkoutBtn = document.getElementById('checkout-btn');
            const cartListContainer = document.getElementById('cart-list-container');
            const checkoutFormContainer = document.getElementById('checkout-form-container');

            if (checkoutBtn && cartListContainer && checkoutFormContainer) {
                checkoutBtn.addEventListener('click', function(e) {
                    e.preventDefault(); // Evita el comportamiento por defecto del botón
                    
                    // 1. Oculta la vista del carrito
                    cartListContainer.style.display = 'none';

                    // 2. Muestra el formulario de checkout
                    checkoutFormContainer.style.display = 'block';

                    // 3. Desplazar la vista al inicio del nuevo formulario
                    checkoutFormContainer.scrollIntoView({ behavior: 'smooth' });
                });
            }
        });
    </script>

</html>