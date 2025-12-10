<?php include 'includes/header.php'; ?>

<main class="ubicanos-container">

    <h1 class="ubicanos-h1">Nuestros Locales y Horarios</h1>

    <div class="locales-grid inline-style-13-a35e2c6d"> 
    <?php
    $locales = [
        [
            "nombre" => "Pastelería Central",
            "direccion" => "Av. Los Pinos 145 – Lima",
            "horario" => "Lunes a Domingo: 8:00 AM - 9:00 PM",
            "img" => "https://pasteleriasanantonio.com/wp-content/uploads/2024/03/Polo-1.jpg" 
        ],
        [
            "nombre" => "Sucursal Norte",
            "direccion" => "Jr. Las Rosas 220 – Los Olivos",
            "horario" => "Lunes a Sábado: 9:00 AM - 8:00 PM",
            "img" => "https://pasteleriasanantonio.com/wp-content/uploads/elementor/thumbs/nuevo-local-reo5xagqi142yxckmv0so3atija7d292pb8othtsgc.jpg"
        ],
        [
            "nombre" => "Sucursal Sur",
            "direccion" => "Av. San Juan 780 – San Juan de Miraflores",
            "horario" => "Martes a Domingo: 10:00 AM - 7:00 PM",
            "img" => "https://pasteleriasanantonio.com/wp-content/uploads/2024/03/Magdalena.jpg"  
        ],
        [
            "nombre" => "Miraflores",
            "direccion" => "Av. Vasco Núñez de Balboa 770",
            "horario" => "Martes a Domingo: 10:00 AM - 7:00 PM",
            "img" => "https://pasteleriasanantonio.com/wp-content/uploads/2024/03/Esquina-300x300-1.jpg"  
        ],
        [
            "nombre" => "Local Pet Friendly",
            "direccion" => "Av. Angamos Oeste 1494",
            "horario" => "Martes a Domingo: 10:00 AM - 7:00 PM",
            "img" => "https://pasteleriasanantonio.com/wp-content/uploads/2024/03/Angamos-1-300x300.jpg"  
        ],
        [
            "nombre" => "San Borja (Guardia Civil)",
            "direccion" => "Av. Guardia Civil 503",
            "horario" => "Martes a Domingo: 10:00 AM - 7:00 PM",
            "img" => "https://pasteleriasanantonio.com/wp-content/uploads/2025/09/Dise_o-sin-t_tulo-9-1.png"  
        ],
        [
            "nombre" => "San Isidro",
            "direccion" => "Ca. Amador Merino Reyna 263",
            "horario" => "Martes a Domingo: 10:00 AM - 7:00 PM",
            "img" => "https://pasteleriasanantonio.com/wp-content/uploads/2024/03/Abtao-1-300x300.jpg"  
        ],
        [
            "nombre" => "San Borja (Primavera)",
            "direccion" => "Av. Primavera 373",
            "horario" => "Martes a Domingo: 10:00 AM - 7:00 PM",
            "img" => "https://pasteleriasanantonio.com/wp-content/uploads/2024/03/Chacarilla-1.jpg"  
        ],
    ];
    ?>

    <?php foreach ($locales as $local): ?>
        <div class="local inline-style-14-9bd91a97">
            <img src="<?php echo $local["img"]; ?>" alt="Local en <?php echo $local["nombre"]; ?>" class="inline-style-15-c62ccec0">
            
            <h3><?php echo $local["nombre"]; ?></h3>
            <p><b>Dirección:</b><br><?php echo $local["direccion"]; ?></p>
            <p><b>Horario:</b><br><?php echo $local["horario"]; ?></p>
        </div>
    <?php endforeach; ?>
    
    </div> </main>

<?php include 'includes/footer.php'; ?>