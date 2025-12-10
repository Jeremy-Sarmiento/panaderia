<?php
include 'includes/db.php'; // Incluir DB

// Lógica para procesar el formulario
$mensaje_estado = "";
$clase_estado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Limpiar y validar datos
    $nombre = htmlspecialchars(trim($_POST['nombre']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $telefono = htmlspecialchars(trim($_POST['telefono']));
    $mensaje = htmlspecialchars(trim($_POST['mensaje']));

    // 2. Validación simple
    if (!empty($nombre) && !empty($email) && !empty($mensaje)) {
        
        // 3. INSERTAR EN BASE DE DATOS
        $sql = "INSERT INTO Mensajes (nombre, email, telefono, mensaje) VALUES (?, ?, ?, ?)";
        
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("ssss", $nombre, $email, $telefono, $mensaje);
            
            if ($stmt->execute()) {
                $mensaje_estado = "¡Gracias $nombre! Tu mensaje ha sido guardado. Te contactaremos pronto.";
                $clase_estado = "exito";
            } else {
                $mensaje_estado = "Hubo un error al guardar tu mensaje. Inténtalo de nuevo.";
                $clase_estado = "error";
            }
            $stmt->close();
        } else {
            $mensaje_estado = "Error en la preparación de la consulta: " . $conn->error;
            $clase_estado = "error";
        }
        
    } else {
        $mensaje_estado = "Por favor, completa todos los campos obligatorios.";
        $clase_estado = "error";
    }
}
?>

<?php include 'includes/header.php'; ?>
<body>
    <div class="contacto-wrapper">
        <div class="titulo-seccion">
            <h1>Contáctanos</h1>
            <p>¿Tienes un pedido especial o una consulta? Estamos aquí para hornear tus ideas.</p>
        </div>

        <?php if (!empty($mensaje_estado)): ?>
            <div class="alerta <?php echo $clase_estado; ?>">
                <?php echo $mensaje_estado; ?>
            </div>
        <?php endif; ?>

        <div class="contacto-grid">
            
            <div class="formulario-contacto">
                <form action="contactanos.php" method="POST">
                    <div class="form-group">
                        <label for="nombre">Nombre Completo</label>
                        <input type="text" id="nombre" name="nombre" placeholder="Ej: Lizbet Valdez" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Correo Electrónico</label>
                        <input type="email" id="email" name="email" placeholder="Ej: liz123@gmail.com" required>
                    </div>

                    <div class="form-group">
                        <label for="telefono">Teléfono (Opcional)</label>
                        <input type="tel" id="telefono" name="telefono" placeholder="Ej: +51 999 999 999">
                    </div>

                    <div class="form-group">
                        <label for="mensaje">Tu Mensaje o Pedido</label>
                        <textarea id="mensaje" name="mensaje" rows="5" placeholder="Cuéntanos qué necesitas..." required></textarea>
                    </div>

                    <button type="submit" class="btn-enviar">Enviar Mensaje</button>
                </form>
            </div>

            <div class="info-contacto">
                <div>
                    <h2>Información de Contacto</h2>
                    <p class="inline-style-6-dd7272cd">Visítanos en nuestra tienda o llámanos para pedidos personalizados.</p>

                    <div class="info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div class="info-texto">
                            <h3>Dirección</h3>
                            <p>Av. Principal 123, La Joya<br>Arequipa, Perú</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <i class="fas fa-phone-alt"></i>
                        <div class="info-texto">
                            <h3>Teléfono</h3>
                            <p>+51 918 772 320</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <i class="fas fa-envelope"></i>
                        <div class="info-texto">
                            <h3>Email</h3>
                            <p>pedidos@pasteleriahl.com</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <i class="fas fa-clock"></i>
                        <div class="info-texto">
                            <h3>Horario</h3>
                            <p>Lun - Sab: 8:00 AM - 8:00 PM<br>Dom: 9:00 AM - 2:00 PM</p>
                        </div>
                    </div>
                </div>

                <div class="mapa-container">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m10!1m8!1m3!1d7653.965202978949!2d-71.8208351!3d-16.42571!3m2!1i1024!2i768!4f13.1!5e0!3m2!1ses-419!2spe!4v1765068719019!5m2!1ses-419!2spe" width="600" height="450" class="inline-style-7-93420d78" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div>

</body>
<?php include 'includes/footer.php'; ?>