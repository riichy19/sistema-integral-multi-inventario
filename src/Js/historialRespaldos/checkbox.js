// Cuando se marca o desmarca un checkbox
document.querySelectorAll('.month-checkbox').forEach(function(checkbox) {
    checkbox.addEventListener('change', function() {
        // Obtener el ID del registro y el mes
        const id = this.getAttribute('data-id');
        const month = this.getAttribute('data-month');
        const checked = this.checked ? 1 : 0; // Valor para actualizar (1 o 0)
        
        // Realizar la solicitud AJAX
        var xhr = new XMLHttpRequest();
        xhr.open('POST', '../src/backend/historialRespaldos/update_month.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                console.log('Actualización completada: ' + xhr.responseText);
            }
        };
        xhr.send('id=' + id + '&month=' + month + '&value=' + checked);
    });
});