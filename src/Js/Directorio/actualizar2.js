$('#editarRegistroForm').submit(function(event) {
    event.preventDefault(); // Prevenir el envío del formulario

    var formData = $(this).serialize(); // Serializar los datos del formulario

    $.ajax({
        type: 'POST',
        url: 'backend/Directorio/actualizar_registro.php',
        data: formData,
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                alert('Registro actualizado exitosamente');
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
});