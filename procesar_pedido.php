<?php
session_start();
include 'includes/db.php'; // Incluir conexión a la BD

// 1. Validar que la solicitud sea POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: carrito.php');
    exit();
}

// 2. Verificar si hay productos en el carrito
if (empty($_SESSION['cart'])) {
    header('Location: carrito.php');
    exit();
}

// 3. Obtener Usuario (si está logueado) o NULL
$cliente_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : "NULL"; 

// 4. Calcular Total
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $price = isset($item['price']) ? $item['price'] : 0.00;
    $total += $item['quantity'] * $price;
}

// 5. Insertar en la tabla PEDIDOS
// Estado por defecto: 'Pendiente'
$sql_pedido = "INSERT INTO Pedidos (cliente_id, fecha_pedido, estado, total) VALUES ($cliente_id, NOW(), 'Pendiente', $total)";

if ($conn->query($sql_pedido) === TRUE) {
    $pedido_id = $conn->insert_id; // Obtener el ID del pedido recién creado

    // 6. Insertar en la tabla DETALLE_PEDIDO
    $sql_detalle = "INSERT INTO Detalle_Pedido (pedido_id, producto_id, cantidad, precio_unitario, subtotal) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql_detalle);

    foreach ($_SESSION['cart'] as $product_id => $item) {
        $cantidad = $item['quantity'];
        $precio = isset($item['price']) ? $item['price'] : 0.00;
        $subtotal = $cantidad * $precio;

        $stmt->bind_param("iiidd", $pedido_id, $product_id, $cantidad, $precio, $subtotal);
        $stmt->execute();
    }
    $stmt->close();

    // 7. Éxito: Limpiar carrito y establecer bandera
    unset($_SESSION['cart']);
    $_SESSION['compra_exitosa'] = true;
    
} else {
    // Manejo de error básico
    $_SESSION['error_pedido'] = "Error al procesar el pedido: " . $conn->error;
}

$conn->close();

// 8. Redirigir
header('Location: carrito.php');
exit();
?>