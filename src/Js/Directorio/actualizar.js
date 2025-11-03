$(document).ready(function() {
    // Función para mostrar el mensaje de éxito
    function mostrarMensajeExito(mensaje) {
        $('#success-message').text(mensaje).show();
        setTimeout(function() {
            $('#success-message').hide();
        }, 3000); // Ocultar el mensaje después de 3 segundos
    }

    // Manejar el envío del formulario dentro de los modales
    $('form').submit(function(event) {
        event.preventDefault(); // Prevenir el comportamiento predeterminado de envío de formulario

        var formData = $(this).serialize(); // Serializar los datos del formulario

        // Realizar una solicitud AJAX
        $.ajax({
            type: 'POST',
            url: 'backend/Directorio/actualizar_estado.php', // La URL al archivo PHP que maneja la actualización
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    mostrarMensajeExito('Actualización exitosa');
                } else {
                    // Manejar el caso de error si es necesario
                }
                $('.modal').modal('hide'); // Cerrar el modal
            },
            error: function() {
                // Manejar errores de la solicitud AJAX si es necesario
            }
        });
    });

    // Asegurarse de que no quede un backdrop residual
    $('.modal').on('hidden.bs.modal', function () {
        $('body').removeClass('modal-open');
        $('.modal-backdrop').remove();
    });
});