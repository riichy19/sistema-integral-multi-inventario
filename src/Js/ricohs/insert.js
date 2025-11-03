// Definir calcularDiferencia en el ámbito global
function calcularDiferencia() {
    // Obtener los valores de los inputs
    let lecturaAnterior = document.getElementById('lectAnte').value;
    let lecturaActual = document.getElementById('LectuActual').value;

    // Convertir los valores a números (soporta negativos y positivos)
    lecturaAnterior = lecturaAnterior !== "" ? parseFloat(lecturaAnterior) : 0;
    lecturaActual = lecturaActual !== "" ? parseFloat(lecturaActual) : 0;

    // Calcular la diferencia
    let diferencia = lecturaActual - lecturaAnterior;

    // Actualizar el campo readonly con la diferencia
    document.getElementById('dif').value = diferencia;

    console.log("Diferencia calculada:", diferencia); // Para depuración
}

// Inicializar los eventos una vez que el DOM esté cargado
document.addEventListener('DOMContentLoaded', function() {
    // Detectar cambios en los campos de lectura y calcular la diferencia
    document.getElementById('lectAnte').addEventListener('input', calcularDiferencia);
    document.getElementById('LectuActual').addEventListener('input', calcularDiferencia);
});

// Función para enviar el nuevo registro
function submitNuevoRegistro() {
    // Calcular la diferencia antes de enviar el formulario
    calcularDiferencia();

    // Serializar los datos del formulario
    var formData = $('#nuevoRegistroForm').serialize();
    console.log("Datos enviados:", formData); // Para depuración

    // Realizar la solicitud AJAX
    $.ajax({
        type: 'POST',
        url: 'backend/ricohs/insert.php',
        data: formData,
        success: function(response) {
            console.log("Respuesta del servidor:", response); // Para depuración
            alert('Registro guardado exitosamente.');
            $('#nuevoRegistroModal').modal('hide');
            location.reload();
        },
        error: function() {
            alert('Hubo un error al guardar el registro.');
        }
    });
}