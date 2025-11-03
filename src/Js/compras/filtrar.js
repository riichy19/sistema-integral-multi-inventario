function filterData() {
    var filterType = document.getElementById('filterType').value;
    var filterValue = document.getElementById('filterValue').value;

    // Realizar petición AJAX para obtener datos filtrados
    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'backend/compras/filtrar.php?filterType=' + filterType + '&filterValue=' + encodeURIComponent(filterValue), true);
    xhr.onload = function() {
        if (xhr.status === 200) {
            document.getElementById('tableBody').innerHTML = xhr.responseText;

            // No es necesario reasignar eventos si usas delegación de eventos.
        } else {
            console.error('Error al obtener los datos filtrados.');
        }
    };
    xhr.send();
}
// Delegación de eventos para el botón editar
$(document).on('click', '.editar-button', function() {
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
// Delegación de eventos para el botón eliminar
$(document).on('click', '.eliminar-button', function() {
    var id = $(this).data('id');
    console.log('ID a eliminar:', id); // Log para verificar el ID

    if (confirm('¿Estás seguro de que deseas eliminar este registro?')) {
        // Enviar la solicitud AJAX para eliminar el registro
        $.ajax({
            url: 'backend/compras/eliminar.php',
            type: 'POST',
            data: { id: id },
            success: function(response) {
                alert(response);
                // Recargar la página o actualizar la tabla
                location.reload();
            },
            error: function(xhr, status, error) {
                alert('Error al eliminar el registro: ' + error);
            }
        });
    }
});

