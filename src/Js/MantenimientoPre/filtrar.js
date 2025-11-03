function filterData() {
    var filterType = document.getElementById("filterType").value;
    var filterValue = document.getElementById("filterValue").value;
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "backend/MantenimientosPre/MantenimientoPreventivo2.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4 && xhr.status == 200) {
            document.getElementById("tableBody").innerHTML = xhr.responseText;

            // Reasignar eventos después de cargar los datos
            addEventListeners();
        }
    };
    xhr.send("filterType=" + filterType + "&filterValue=" + filterValue);
}

// Función para asignar eventos de clic a los botones después de filtrar
function addEventListeners() {
    // Manejar la lógica de edición
    $('.editar-button').on('click', function () {
        var row = $(this).closest('tr');
        var id = row.find('td:eq(0)').text().trim();

        // Asignar los valores al formulario del modal
        $('#Edit_id').val(id);
        $('#Edit_NoQuipo').val(row.find('td:eq(1)').text().trim());
        $('#Edit_resEquipo').val(row.find('td:eq(2)').text().trim());
        $('#Edit_resMante').val(row.find('td:eq(3)').text().trim());
        $('#Edit_1mante').val(row.find('td:eq(4)').text().trim());
        $('#Edit_estado1Mante').val(row.find('td:eq(5)').text().trim());
        $('#Edit_2mante').val(row.find('td:eq(6)').text().trim());
        $('#Edit_2estadoMante').val(row.find('td:eq(7)').text().trim());
        $('#Edit_observa').val(row.find('td:eq(8)').text().trim());

        // Mostrar el modal
        $('#editarRegistroModal').modal('show');
    });

    // Manejar la lógica de eliminación
    $('.eliminar-button').on('click', function () {
        var id = $(this).data('id');
        if (confirm("¿Estás seguro de que deseas eliminar este registro?")) {
            $.ajax({
                type: 'POST',
                url: './backend/MantenimientosPre/eliminar_registro.php',
                data: { id: id },
                success: function (response) {
                    alert(response);
                    filterData(); // Vuelve a cargar los datos filtrados
                },
                error: function () {
                    alert('Error al eliminar el registro.');
                }
            });
        }
    });
}

// Llamar a esta función una vez al cargar la página
$(document).ready(function() {
    addEventListeners();
});
