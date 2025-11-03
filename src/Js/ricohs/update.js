// Función para calcular la diferencia en el formulario de Editar
function calcularDiferenciaEdit() {
    let lecturaAnterior = document.getElementById('lectAnte-edit').value;
    let lecturaActual = document.getElementById('LectuActual-edit').value;

    lecturaAnterior = lecturaAnterior !== "" ? parseFloat(lecturaAnterior) : 0;
    lecturaActual = lecturaActual !== "" ? parseFloat(lecturaActual) : 0;

    let diferencia = lecturaActual - lecturaAnterior;
    document.getElementById('dif-edit').value = diferencia;

    console.log("Diferencia calculada (Edit):", diferencia);
}

// Inicializar los eventos para el formulario de Editar
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('lectAnte-edit') && document.getElementById('LectuActual-edit')) {
        document.getElementById('lectAnte-edit').addEventListener('input', calcularDiferenciaEdit);
        document.getElementById('LectuActual-edit').addEventListener('input', calcularDiferenciaEdit);
    }
});


$(document).ready(function() {
    calcularDiferenciaEdit();

    // Manejar el clic en el botón de editar
    $('.editar-button').on('click', function() {
        var row = $(this).closest('tr');
        var id = row.find('td:eq(0)').text().trim();
        $('#id-edit').val(row.find('td:eq(0)').text().trim());
        // Asignar los valores al formulario del modal
        $('#fecha-edit').val(row.find('td:eq(1)').text().trim());
        $('#modelo-edit').val(row.find('td:eq(2)').text().trim());
        $('#lectAnte-edit').val(row.find('td:eq(3)').text().trim());
        $('#LectuActual-edit').val(row.find('td:eq(4)').text().trim());
        $('#dif-edit').val(row.find('td:eq(5)').text().trim());
        $('#PersoLectura-edit').val(row.find('td:eq(6)').text().trim());
        $('#activi-edit').val(row.find('td:eq(7)').text().trim());
        $('#observa-edit').val(row.find('td:eq(8)').text().trim());

        // Mostrar el modal
        $('#editarRegistroModal').modal('show');
    });

    // Manejar el envío del formulario de edición
    $('#editarRegistroForm').on('submit', function(event) {
        event.preventDefault(); // Prevenir el envío normal del formulario

        var formData = $(this).serialize(); // Serializar los datos del formulario
        var formAction = 'backend/ricohs/update.php';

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