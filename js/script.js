// --- Inicialización ---
document.addEventListener('DOMContentLoaded', () => {
    // lucide.createIcons(); // Comentado si no se usa lucide o asegurar que esté importado
    // switchView('login'); // Comentado porque index.php es la vista principal ahora
});

// --- Referencias ---
// const loginView = document.getElementById('login-view');
// const registerView = document.getElementById('register-view');
// const appView = document.getElementById('app-view');

// --- Función para cambiar vistas ---
// function switchView(viewName) {
//     loginView.classList.add('hidden');
//     registerView.classList.add('hidden');
//     appView.classList.add('hidden');
//
//     if (viewName === 'login') loginView.classList.remove('hidden');
//     if (viewName === 'register') registerView.classList.remove('hidden');
//     if (viewName === 'app') {
//         appView.classList.remove('hidden');
//         lucide.createIcons(); 
//     }
// }

// function showRegister() { switchView('register'); }
// function showLogin() { switchView('login'); }

// --- LOGICA DE LOGIN CON PHP ---
function handleLogin(e) {
    e.preventDefault();

    const inputs = e.target.querySelectorAll('input');
    const email = inputs[0].value;
    const password = inputs[1].value;

    fetch('api/login.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ email: email, password: password })
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                window.location.href = 'index.php'; // Redirigir a index.php
            } else {
                alert("Error: " + data.message);
            }
        })
        .catch(error => console.error('Error:', error));
}

// --- LOGICA DE REGISTRO CON PHP ---
function handleRegister(e) {
    e.preventDefault();

    const inputs = e.target.querySelectorAll('input');
    const userData = {
        nombre: inputs[0].value,
        apellido: inputs[1].value,
        direccion: inputs[2].value,
        email: inputs[3].value,
        password: inputs[4].value
    };

    fetch('api/register.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(userData)
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert("¡Registro exitoso! Ahora inicia sesión.");
                // window.location.href = 'login.php'; // Si hubiera una página de login separada
            } else {
                alert("Error: " + data.message);
            }
        })
        .catch(error => console.error('Error:', error));
}

function logout() {
    if (confirm("¿Cerrar sesión?")) {
        window.location.href = 'api/logout.php'; // Asumiendo que crearás esto o usarás vaciar.php
    }
}

