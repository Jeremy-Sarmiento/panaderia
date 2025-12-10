<?php include 'includes/header.php'; ?>

<main class="login-main">
    <div class="login-card">
        <h1 class="login-title">Regístrate</h1>
        
        <form onsubmit="handleRegister(event)" class="login-form">
            <input type="text" name="nombre" placeholder="Nombre" required class="form-input">
            <input type="text" name="apellido" placeholder="Apellido" required class="form-input">
            <input type="text" name="direccion" placeholder="Dirección" required class="form-input">
            <input type="email" name="email" placeholder="Correo electrónico" required class="form-input">
            <input type="password" name="password" placeholder="Contraseña" required class="form-input">
            
            <button type="submit" class="btn-submit">CREAR CUENTA</button>
        </form>

        <p class="login-footer">
            ¿Ya tienes cuenta? <a href="login.php" class="link-accent">Inicia Sesión</a>
        </p>
    </div>
</main>
<script src="js/script.js"></script>
<?php include 'includes/footer.php'; ?>