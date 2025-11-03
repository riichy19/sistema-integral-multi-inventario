<?php
include __DIR__ . '/../Conexion.php';

// Verificar si se recibió el modelo Ricoh
if (isset($_POST['modelo']) && !empty($_POST['modelo'])) {
    $modelo = $conn->real_escape_string($_POST['modelo']);

    // Nombre del archivo CSV
    $filename = "reporte_ricohs_" . $modelo . ".csv";

    // Establecer cabeceras para descargar el archivo CSV
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=' . $filename);

    // Abrir el archivo en modo escritura
    $output = fopen('php://output', 'w');

    // Escribir los encabezados de la tabla en el CSV
    fputcsv($output, array('ID', 'Fecha', 'Lectura Antes', 'Lectura Actual', 'Diferencia', 'Personal Lectura', 'Actividad', 'Observaciones'));

    // Consultar los datos filtrados por modelo
    $sql = "SELECT id, fecha, lecturaAntes, lecturaActual, diferencia, personalLectura, actividad, observaciones 
            FROM ricohs 
            WHERE modelo = '$modelo'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            // Convertir caracteres especiales en cada valor de la fila
            $converted_row = array_map(function($value) {
                return iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $value);
            }, $row);

            // Escribir la fila convertida en el CSV
            fputcsv($output, $converted_row);
        }
    }

    // Cerrar la conexión
    fclose($output);
    $conn->close();
    exit();
} else {
    echo "Error: No se recibió el modelo Ricoh.";
    exit();
}
?>
