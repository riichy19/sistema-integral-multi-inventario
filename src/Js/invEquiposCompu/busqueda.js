function filterData() {
    var filterType = document.getElementById("filterType").value;
    var filterValue = document.getElementById("filterValue").value;
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "backend/Filters/filterData.php", true);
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

    // Manejar la lógica de eliminación
    $('.eliminar-button').on('click', function () {
        var id = $(this).data('id');
        if (confirm("¿Estás seguro de que deseas eliminar este registro?")) {
            $.ajax({
                type: 'POST',
                url: './backend/InvEquiposCompu/eliminar_registro.php/',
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
