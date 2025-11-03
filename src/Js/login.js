document.addEventListener("DOMContentLoaded", function() {
    const urlParams = new URLSearchParams(window.location.search);
    const error = urlParams.get('error');
    const attempts = urlParams.get('attempts');
    const errorMessage = document.getElementById('error-message');
    const attemptsMessage = document.getElementById('attempts-message');

    if (error) {
        if (error == 1) {
            errorMessage.textContent = "Contraseña incorrecta. inténtelo de nuevo.";
        } else if (error == 2) {
            errorMessage.textContent = "Demasiados intentos fallidos. Por favor, inténtelo más tarde.";
        }
    }

    if (attempts) {
        attemptsMessage.textContent = `Intentos fallidos: ${attempts}`;
    }

    const loginForm = document.getElementById('login-form');
    loginForm.addEventListener('submit', function() {
        const loginBox = document.querySelector('.login-box');
        loginBox.classList.add('submitting');
    });
});
