$(document).ready(function() {
    // Detectar el cambio en los checkboxes
    $('.month-checkbox').on('change', function() {
        var checkbox = $(this);
        var id = checkbox.data('id');
        var column = checkbox.data('month');
        var isChecked = checkbox.is(':checked') ? 1 : 0;

        // Enviar solicitud AJAX para actualizar el estado
        $.ajax({
            url: 'backend/ips/checkbox.php',  // Archivo PHP para manejar la actualización
            type: 'POST',
            data: {
                id: id,
                column: column,
                isChecked: isChecked
            },
            success: function(response) {
                console.log('Estado actualizado:', response);
            },
            error: function() {
                alert('Error al actualizar el estado.');
            }
        });
    });
});
