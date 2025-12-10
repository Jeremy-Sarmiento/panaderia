<?php include 'includes/header.php'; ?>

<main class="login-main">
    <div class="login-card">
        <h1 class="login-title">Iniciar Sesión</h1>
        
        <form onsubmit="handleLogin(event)" class="login-form">
            <input type="email" name="email" placeholder="Correo electrónico" required class="form-input">
            <input type="password" name="password" placeholder="Contraseña" required class="form-input">
            
            <button type="submit" class="btn-submit">INGRESAR</button>
        </form>

        <p class="login-footer">
            ¿No tienes cuenta? <a href="register.php" class="link-accent">Regístrate aquí</a>
        </p>
    </div>
</main>

<script src="js/script.js"></script>
<?php include 'includes/footer.php'; ?>