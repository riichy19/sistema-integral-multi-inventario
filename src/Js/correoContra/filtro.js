function filterData() {
    var filterType = document.getElementById("filterType").value;
    var filterValue = document.getElementById("filterValue").value;

    // Crear objeto XMLHttpRequest
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "backend/correContra/correContra2.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    // Manejar la respuesta del servidor
    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4 && xhr.status == 200) {
            document.getElementById("tableBody").innerHTML = xhr.responseText;
        }
    };

    // Enviar la solicitud con los parámetros
    xhr.send("filterType=" + filterType + "&filterValue=" + filterValue);
}
//EL TRUCO ESTA EN EL BACK 2, EL JAVA QUE OCUPAS Y DIRECTORIOS
$(document).on('click', '.editar-button', function() {
    var row = $(this).closest('tr');
    var id = row.find('td:eq(0)').text().trim();

    // Asignar los valores al formulario del modal
    $('#edit_id').val(id);
    $('#Edit_nombrecomple').val(row.find('td:eq(1)').text().trim());
    $('#Edit_correoelect').val(row.find('td:eq(2)').text().trim());
    $('#Edit_primero').val(row.find('td:eq(3)').text().trim());
    $('#Edit_segundo').val(row.find('td:eq(4)').text().trim());
    $('#Edit_tercero').val(row.find('td:eq(5)').text().trim());
    $('#Edit_contrasena').val(row.find('td:eq(6)').text().trim());
    $('#Edit_observa').val(row.find('td:eq(7)').text().trim());
    // Mostrar el modal
    $('#editarRegistroModal').modal('show');
});

$(document).ready(function() {
    // Delegar el evento de click en el botón eliminar
    $(document).on('click', '.eliminar-button', function() {
        // Obtener el ID del registro a eliminar
        var id = $(this).data('id');

        // Confirmar si el usuario quiere eliminar el registro
        if (confirm('¿Estás seguro de que deseas eliminar este registro?')) {
            // Enviar la solicitud AJAX para eliminar el registro
            $.ajax({
                url: 'backend/correContra/eliminar.php',
                type: 'POST',
                data: { id: id },
                success: function(response) {
                    alert(response);
                    // Recargar la página para actualizar la tabla
                    location.reload();
                },
                error: function(xhr, status, error) {
                    alert('Error al eliminar el registro: ' + error);
                }
            });
        }
    });
});
