$(document).ready(function() {
    function mostrarMensajeExito(mensaje) {
        $('#success-message').text(mensaje).show();
        setTimeout(function() {
            $('#success-message').hide();
        }, 3000);
    }

    $('#nuevoRegistroForm').submit(function(event) {
        event.preventDefault();
        var formData = $(this).serialize();

        $.ajax({
            type: 'POST',
            url: 'backend/Directorio/insertar_registro.php',
            data: formData,
            dataType: 'json',
            success: function(response) {
                console.log(response); // Mostrar la respuesta en la consola
                if (response.success) {
                    mostrarMensajeExito('Registro exitoso');
                } else {
                    alert('Error: ' + response.message);
                }
                $('#nuevoRegistroModal').modal('hide');
            },
            error: function(xhr, status, error) {
                console.error('Error en la solicitud AJAX:', error); // Mostrar el error en la consola
                console.error(xhr.responseText); // Mostrar la respuesta del servidor en la consola
                alert('Error en la solicitud AJAX: ' + error);
            }
        });
    });

    $('.modal').on('hidden.bs.modal', function () {
        $('body').removeClass('modal-open');
        $('.modal-backdrop').remove();
    });
});
