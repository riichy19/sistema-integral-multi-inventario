$(document).ready(function() {
    // Manejar el clic en el botón de editar
    $('.editar-button').on('click', function() {
        var row = $(this).closest('tr');
        var id = row.find('td:eq(0)').text().trim();
        
        // Asignar los valores al formulario del modal
        $('#edit_id').val(id);
        $('#edit_fecha').val(row.find('td:eq(1)').text().trim());
        $('#edit_articu').val(row.find('td:eq(2)').text().trim());
        $('#edit_articuComprados').val(row.find('td:eq(3)').text().trim());
        $('#edit_proveeuno').val(row.find('td:eq(4)').text().trim());
        $('#edit_preciouno').val(row.find('td:eq(5)').text().trim());
        $('#edit_precioTotal').val(row.find('td:eq(6)').text().trim());

        $('#edit_proveedos').val(row.find('td:eq(7)').text().trim());
        $('#edit_preciodos').val(row.find('td:eq(8)').text().trim());
        $('#edit_proveetres').val(row.find('td:eq(9)').text().trim());
        $('#edit_preciotres').val(row.find('td:eq(10)').text().trim());        
        $('#edit_tipoProducto').val(row.find('td:eq(11)').text().trim());
        $('#edit_empres').val(row.find('td:eq(12)').text().trim());
        $('#edit_area').val(row.find('td:eq(13)').text().trim());
        $('#edit_usuari').val(row.find('td:eq(14)').text().trim());
        $('#edit_observa').val(row.find('td:eq(15)').text().trim());

        // Mostrar el modal
        $('#editarRegistroModal').modal('show');
    });

    // Manejar el envío del formulario de edición
    $('#editarRegistroForm').on('submit', function(event) {
        event.preventDefault(); // Prevenir el envío normal del formulario
        
        var formData = $(this).serialize(); // Serializar los datos del formulario
        var formAction = 'backend/compras/editar.php';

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
