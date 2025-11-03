function verificarContrasena() {
    // Selecciona el botón
    const button = document.getElementById('passwordButton');

    // Agrega la animación de carga al botón
    button.classList.add('loading-animation');

    // Solicita la contraseña al usuario
    const password = prompt("Por favor ingresa tu contraseña para acceder:");

    if (password) {
        // Realiza una solicitud AJAX a PHP para verificar la contraseña
        fetch('backend/Directorio/verificarContrasena.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ password: password })
            })
            .then(response => response.json())
            .then(data => {
                // Quita la animación después de la respuesta
                button.classList.remove('loading-animation');

                if (data.success) {
                    // Si la contraseña es correcta, redirige al usuario
                    window.location.href = 'correContra.php';
                } else {
                    // Si es incorrecta, muestra una alerta
                    alert("Contraseña incorrecta. No tienes permiso para acceder.");
                }
            })
            .catch(error => {
                console.error('Error:', error);
                button.classList.remove('loading-animation'); // Quita la animación en caso de error
            });
    } else {
        alert("Debes ingresar una contraseña para continuar.");
        button.classList.remove('loading-animation'); // Quita la animación si no hay contraseña
    }
}