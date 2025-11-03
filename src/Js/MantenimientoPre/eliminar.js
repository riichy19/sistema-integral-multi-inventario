$(document).ready(function() {
    $('.eliminar-button').click(function() {
        // Obtener el ID del registro a eliminar
        var id = $(this).data('id');

        // Confirmar si el usuario quiere eliminar el registro
        if (confirm('¿Estás seguro de que deseas eliminar este registro?')) {
            // Enviar la solicitud AJAX para eliminar el registro
            $.ajax({
                url: 'backend/MantenimientosPre/eliminar_registro.php',
                type: 'POST',
                data: { id: id },
                success: function(response) {
                    alert(response);
                    // Recargar la página para actualizar la tabla
                    location.reload();
                },
                error: function(xhr, status, error) {
                    alert('Error al eliminar el registro: ' + error);
                }
            });
        }
    });
});        
