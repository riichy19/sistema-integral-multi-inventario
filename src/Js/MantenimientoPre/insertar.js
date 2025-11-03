function submitNuevoRegistro() {
    var formData = $('#nuevoRegistroForm').serialize();
    
    $.ajax({
        type: 'POST',
        url: 'backend/MantenimientosPre/nuevoRegistroMante.php',
        data: formData,
        success: function(response) {
            alert('Registro guardado exitosamente.');
            $('#nuevoRegistroModal').modal('hide');
            // Aquí puedes actualizar la tabla con el nuevo registro, o recargar la página
            location.reload();
        },
        error: function() {
            alert('Hubo un error al guardar el registro.');
        }
    });
}
