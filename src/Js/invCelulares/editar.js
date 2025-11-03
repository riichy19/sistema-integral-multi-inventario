$(document).ready(function() {
    // Manejar el clic en el botón de editar
    $('.editar-button').on('click', function() {
        var row = $(this).closest('tr');
        var id = row.find('td:eq(0)').text().trim();
        
        // Asignar los valores al formulario del modal
        $('#Edit_id').val(id);
        $('#Edit_responsable').val(row.find('td:eq(1)').text().trim());
        $('#Edit_sucursal').val(row.find('td:eq(2)').text().trim());
        $('#Edit_modelo').val(row.find('td:eq(3)').text().trim());
        $('#Edit_numerotel').val(row.find('td:eq(4)').text().trim());
        $('#Edit_imei').val(row.find('td:eq(5)').text().trim());
        $('#Edit_numeroSerie').val(row.find('td:eq(6)').text().trim());
        $('#Edit_planDatos').val(row.find('td:eq(7)').text().trim());
        $('#Edit_descripcion').val(row.find('td:eq(8)').text().trim());

        // Mostrar el modal
        $('#editarRegistroModal').modal('show');
    });

    // Manejar el envío del formulario de edición
    $('#editarRegistroForm').on('submit', function(event) {
        event.preventDefault(); // Prevenir el envío normal del formulario
        
        var formData = $(this).serialize(); // Serializar los datos del formulario
        var formAction = 'backend/InvCelulares/update_registro.php';

        $.ajax({
            type: 'POST',
            url: formAction,
            data: formData,
            success: function(response) {
                alert('Registro actualizado exitosamente.');
                $('#editarRegistroModal').modal('hide');
                location.reload(); // Recargar la página para reflejar los cambios
            },
            error: function() {
                alert('Hubo un error al actualizar el registro.');
            }
        });
    });
});