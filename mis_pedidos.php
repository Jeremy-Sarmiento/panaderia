<?php
session_start();
include 'includes/db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$page_title = 'Mis Pedidos';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Lupita</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/global.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="css/layout.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="css/orders.css?v=<?php echo time(); ?>">
    <style>
        /* Temporarily include header styles if they are missing or if we need specific overrides */
    </style>
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <main class="orders-container">
        <h1 class="page-title">Mis Pedidos</h1>

        <?php
        // Fetch orders for the logged-in user
        $sql_orders = "SELECT pedido_id, fecha_pedido, estado, total 
                       FROM Pedidos 
                       WHERE cliente_id = ? 
                       ORDER BY fecha_pedido DESC";
        
        $stmt_orders = $conn->prepare($sql_orders);
        $stmt_orders->bind_param("i", $user_id);
        $stmt_orders->execute();
        $result_orders = $stmt_orders->get_result();

        if ($result_orders->num_rows > 0) {
            echo '<div class="orders-list">';
            
            while ($order = $result_orders->fetch_assoc()) {
                $pedido_id = $order['pedido_id'];
                $fecha = date('d/m/Y H:i', strtotime($order['fecha_pedido']));
                $estado = $order['estado'];
                $total = number_format($order['total'], 2);
                
                // Class for status styling
                $status_class = 'status-' . strtolower(str_replace(' ', '-', $estado));
                
                echo '<div class="order-card">';
                echo '  <div class="order-header">';
                echo '      <div class="order-info">';
                echo '          <div><strong>FECHA</strong>' . $fecha . '</div>';
                echo '          <div><strong>TOTAL</strong>S/ ' . $total . '</div>';
                echo '          <div><strong>PEDIDO #</strong>' . $pedido_id . '</div>';
                echo '      </div>';
                echo '      <div class="order-status ' . $status_class . '">' . $estado . '</div>';
                echo '  </div>';
                
                echo '  <div class="order-items">';
                
                // Fetch items for this order
                $sql_details = "SELECT p.nombre, p.imagen, dp.cantidad, dp.precio_unitario, dp.subtotal 
                                FROM Detalle_Pedido dp 
                                JOIN Productos p ON dp.producto_id = p.producto_id 
                                WHERE dp.pedido_id = ?";
                
                $stmt_details = $conn->prepare($sql_details);
                $stmt_details->bind_param("i", $pedido_id);
                $stmt_details->execute();
                $result_details = $stmt_details->get_result();
                
                while ($item = $result_details->fetch_assoc()) {
                    echo '<div class="order-item">';
                    echo '  <div class="item-image"><img src="' . htmlspecialchars($item['imagen']) . '" alt="' . htmlspecialchars($item['nombre']) . '"></div>';
                    echo '  <div class="item-details">';
                    echo '      <span class="item-name">' . htmlspecialchars($item['nombre']) . '</span>';
                    echo '      <span class="item-meta">Cant: ' . $item['cantidad'] . ' | Precio: S/ ' . number_format($item['precio_unitario'], 2) . '</span>';
                    echo '  </div>';
                    echo '  <div class="item-subtotal">S/ ' . number_format($item['subtotal'], 2) . '</div>';
                    echo '</div>';
                }
                
                echo '  </div>'; // End order-items
                echo '</div>'; // End order-card
                
                $stmt_details->close();
            }
            
            echo '</div>'; // End orders-list
            
        } else {
            echo '<div class="no-orders">';
            echo '  <i class="fas fa-shopping-basket fa-3x" style="color: #ccc; margin-bottom: 20px;"></i>';
            echo '  <p>Aún no has realizado ninguna compra.</p>';
            echo '  <a href="index.php" class="btn-shop">Ir a comprar</a>';
            echo '</div>';
        }

        $stmt_orders->close();
        ?>

    </main>

    <?php include 'includes/footer.php'; ?>

</body>
</html>
