// Cuando se marca o desmarca un checkbox
document.querySelectorAll('.month-checkbox').forEach(function(checkbox) {
    checkbox.addEventListener('change', function() {
        const id = this.getAttribute('data-id');
        const month = this.getAttribute('data-month');
        const isChecked = this.checked; // True si está marcado, False si se desmarcó

        // Si se desmarca el checkbox, mostrar la alerta de confirmación
        if (!isChecked) {
            const confirmation = confirm('¿Estás seguro de que deseas desmarcar este mes?');
            if (!confirmation) {
                // Si el usuario cancela, revertimos el checkbox a su estado original (marcado)
                this.checked = true;
                return; // No continuamos con la solicitud AJAX
            }
        }

        const value = isChecked ? 1 : 0; // Valor para actualizar (1 si está marcado, 0 si se desmarcó)

        // Realizar la solicitud AJAX
        var xhr = new XMLHttpRequest();
        xhr.open('POST', '../src/backend/historialRespaldos/update_month.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                console.log('Actualización completada: ' + xhr.responseText);
            }
        };
        xhr.send('id=' + id + '&month=' + month + '&value=' + value);
    });
});