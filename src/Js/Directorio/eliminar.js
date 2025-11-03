// Función para eliminar un registro
$(document).on('click', '.eliminar-button', function() {
    if (confirm('¿Estás seguro de que deseas eliminar este registro?')) {
        var id = $(this).data('id');

        $.ajax({
            type: 'POST',
            url: 'backend/Directorio/eliminar_registro.php',
            data: { id: id },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert('Registro eliminado exitosamente');
                    location.reload(); // Recargar la página para ver los cambios
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error('Error en la solicitud AJAX:', error);
                alert('Error en la solicitud AJAX: ' + error);
            }
        });
    }
});