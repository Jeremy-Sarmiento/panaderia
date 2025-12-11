<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupita - El Capricho Perfecto</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/global.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="css/layout.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="css/home.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="css/products.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="css/cart.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="css/locations.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="css/auth.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="css/contact.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="css/about.css?v=<?php echo time(); ?>">
    <!-- <link rel="stylesheet" href="css/estilos.css?v=<?php echo time(); ?>"> -->
</head>
<body>

    <header class="main-header">
        <div>
            <a href="index.php" class="logo">
                <img src="img/logo.png" alt="Logo H&L" class="inline-style-16-ad11e298">
            </a>
        </div>
        
        <nav class="main-nav">
            <ul>
                <li><a href="index.php">Menú</a></li>
                <li><a href="nosotros.php">Nosotros</a></li>
                <li><a href="ubicanos.php">Locales</a></li>
                <li><a href="contactanos.php">Contáctanos</a></li>
            </ul>
        </nav>
        <div class="user-actions">
            <form action="buscar.php" method="get" class="search-form">
                <input type="text" name="q" placeholder="Buscar..." value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>">
            </form>
            
            <?php
            if (session_status() == PHP_SESSION_NONE) {
                session_start();
            }
            if (isset($_SESSION['nombre'])) {
                echo '<span style="font-weight: bold; color: #a00000;">Hola, ' . htmlspecialchars($_SESSION['nombre']) . '</span>';
                echo '<a href="#" onclick="logout()" class="mi-cuenta" style="font-size: 0.9em; margin-left: 10px;color: #8d3737ff;">(cerrar sesión)</a>';
                echo '<a href="mis_pedidos.php" class="mi-cuenta" style="margin-left: 15px;">Mis Pedidos</a>';
            } else {
                echo '<a href="login.php" class="mi-cuenta">mi cuenta</a>';
            }
            ?>
            
            <a href="carrito.php" class="carrito">🛒</a> 
        </div>
    </header>