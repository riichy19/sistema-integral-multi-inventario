function submitNuevoRegistro() {
    var formData = $('#nuevoRegistroForm').serialize();

    $.ajax({
        type: 'POST',
        url: 'backend/historialRespaldos/insertar_carpeta.php',
        data: formData,
        dataType: 'json',
        success: function(response) {
            alert(response.message); // Mensaje del servidor
            $('#nuevoRegistroModal').modal('hide');
            location.reload(); // Recarga la página para reflejar los cambios
        },
        error: function(xhr) {
            if (xhr.status === 400 || xhr.status === 500) {
                // Errores controlados del backend
                var response = JSON.parse(xhr.responseText);
                alert(response.message);
            } else {
                // Otros errores inesperados
                alert('Error inesperado al guardar el registro.');
            }
        }
    });
}
