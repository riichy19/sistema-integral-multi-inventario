$(document).ready(function() {
    // Manejar el clic en el botón de editar
    $(document).on('click', '.editar-button', function() {
        var id = $(this).data('id'); // Obtener el ID del registro

        // Realizar una solicitud AJAX para obtener los datos del registro
        $.ajax({
            type: 'GET',
            url: 'backend/Directorio/obtener_registro.php', // Ruta del archivo PHP que devolverá los datos del registro
            data: { id: id },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    // Rellenar el formulario del modal con los datos del registro
                    $('#editar-id').val(response.data.id);
                    $('#editar-nombre').val(response.data.nombre);
                    $('#editar-puesto').val(response.data.puesto);
                    $('#editar-ext').val(response.data.ext);
                    $('#editar-celular').val(response.data.celular);
                    $('#editar-correo').val(response.data.correo);
                    $('#editar-area').val(response.data.area);
                    $('#editar-lugar_estado').val(response.data.lugar_estado);

                    // Abrir el modal de edición
                    $('#editarRegistroModal').modal('show');
                } else {
                    alert('Error: No se pudieron obtener los datos del registro.');
                }
            },
            error: function() {
                alert('Error en la solicitud AJAX.');
            }
        });
    });
});