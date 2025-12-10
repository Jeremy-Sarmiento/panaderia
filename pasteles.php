<?php
session_start();
// 1. Incluir el archivo de configuración de la base de datos
include 'includes/db.php';

// 2. Definir la consulta SQL para obtener SOLO los pasteles
$sql = "SELECT producto_id, nombre, descripcion, precio, imagen FROM Productos WHERE categoria = 'pasteles' ORDER BY nombre ASC";
$result = $conn->query($sql);

// --- Lógica del Carrito (Se mantiene) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $quantity = 1; 

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = array(
            'name' => $product_name,
            'quantity' => $quantity,
            'price' => (float)$_POST['price'] 
        );
    }
    header('Location: pasteles.php'); 
    exit();
}
?>
<?php include 'includes/header.php'; ?>
    
    <!-- Estilos movidos a css/estilos.css -->
    <main>
        <section class="pasteles-section">
            <h1 class="inline-style-11-14011386">Nuestros Pasteles</h1>
            
            <div class="pasteles-grid">
                
                <?php 
                if ($result && $result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        $imagen = !empty($row['imagen']) ? $row['imagen'] : 'img/placeholder_pastel.png';
                ?>
                    <div class="pastel-item">
                        <div class="pastel-image" style="background-image: url('<?php echo htmlspecialchars($imagen); ?>');"></div>
                        <div class="pastel-content">
                            <h2><?php echo htmlspecialchars($row['nombre']); ?></h2>
                            <p><?php echo htmlspecialchars($row['descripcion']); ?></p>
                            <p class="price">S/ <?php echo htmlspecialchars(number_format($row['precio'], 2)); ?></p>
                            
                            <form action="pasteles.php" method="POST">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($row['producto_id']); ?>">
                                <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($row['nombre']); ?>">
                                <input type="hidden" name="price" value="<?php echo htmlspecialchars($row['precio']); ?>">
                                
                                <button type="submit" class="agregar-btn">🛒 AGREGAR AL CARRITO</button>
                            </form>
                        </div>
                    </div>
                <?php 
                    }
                } else {
                    echo "<p style='text-align: center; grid-column: 1 / -1;'>No se encontraron pasteles en la base de datos.</p>";
                }
                $conn->close();
                ?>
                
            </div>

            <div class="carrito-nav-container inline-style-12-72a68ac3">
                <a href="carrito.php" class="ir-carrito-btn">Ir al Carrito</a>
            </div>
            
        </section>
    </main>
    
<?php include 'includes/footer.php'; ?>