$(document).ready(function () {
    // Manejar el clic en el botón de editar
    $('.editar-button').on('click', function () {
        var row = $(this).closest('tr');
        var id = row.find('td:eq(0)').text().trim();

        // Asignar los valores al formulario del modal
        $('#editarid').val(id);
        $('#editarnombreEquipo').val(row.find('td:eq(1)').text().trim());
        $('#editarresponsable').val(row.find('td:eq(2)').text().trim());
        $('#editarenUso').val(row.find('td:eq(3)').text().trim());
        $('#editar_ubicacion').val(row.find('td:eq(4)').text().trim());
        $('#editar_area').val(row.find('td:eq(5)').text().trim());
        $('#editar_marca').val(row.find('td:eq(6)').text().trim());
        $('#editar_tipo').val(row.find('td:eq(7)').text().trim());
        $('#editar_modeCPU').val(row.find('td:eq(8)').text().trim());
        $('#editar_serie').val(row.find('td:eq(9)').text().trim());
        $('#editar_modeloMonitor').val(row.find('td:eq(10)').text().trim());
        $('#editar_ip').val(row.find('td:eq(11)').text().trim());
        $('#editar_tipoIP').val(row.find('td:eq(12)').text().trim());
        $('#editar_observaciones').val(row.find('td:eq(13)').text().trim());
        $('#editar_restauracion').val(row.find('td:eq(14)').text().trim());
        $('#editar_dominio').val(row.find('td:eq(15)').text().trim());
        $('#editar_teclado').val(row.find('td:eq(16)').text().trim());
        $('#editar_mouse').val(row.find('td:eq(17)').text().trim());
        $('#editar_asegurado').val(row.find('td:eq(18)').text().trim());
        $('#editar_fecha_segurado').val(row.find('td:eq(19)').text().trim());
        $('#editar_monAsegura').val(row.find('td:eq(20)').text().trim());
        $('#editar_SistOperativo').val(row.find('td:eq(21)').text().trim());
        $('#editar_ram').val(row.find('td:eq(22)').text().trim());
        $('#editar_disDuro').val(row.find('td:eq(23)').text().trim());
        $('#editar_procesador').val(row.find('td:eq(24)').text().trim());
        $('#editar_seMonitor').val(row.find('td:eq(25)').text().trim());
        $('#editar_officeV').val(row.find('td:eq(26)').text().trim());
        $('#editar_camBateria').val(row.find('td:eq(27)').text().trim());
        $('#editar_moNB').val(row.find('td:eq(28)').text().trim());
        $('#editar_numSeNB').val(row.find('td:eq(29)').text().trim());

        // Mostrar el modal
        $('#editarRegistroModal').modal('show');
    });

    // Manejar el envío del formulario de edición
    $('#editarRegistroForm').on('submit', function (event) {
        event.preventDefault(); // Prevenir el envío normal del formulario

        // Realizar la solicitud AJAX
        $.ajax({
            type: 'POST',
            url: 'backend/InvEquiposCompu/update_registro.php?id=' + $('#editarid').val(),
            data: $(this).serialize(),
            success: function (response) {
                alert(response); // Mostrar una alerta con la respuesta del servidor
                $('#editarRegistroModal').modal('hide'); // Ocultar el modal después de la actualización
                location.reload(); // Opcional: recargar la página para mostrar los cambios
            },
            error: function () {
                alert('Error al actualizar el registro.'); // Mensaje de error si falla la solicitud
            }
        });
    });
});
