<?php
include __DIR__ . '/../Conexion.php';
// Nombre del archivo CSV
$filename = "historial_respaldos.csv";

// Establecer cabeceras para descargar el archivo CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $filename);

// Abrir el archivo en modo escritura
$output = fopen('php://output', 'w');

// Escribir los encabezados de la tabla en el CSV
fputcsv($output, array(
    'ID', 'carpetas 2024', 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
    'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
));

// Consultar todos los datos de la tabla
$sql = "SELECT * FROM respaldoshis";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Convertir caracteres especiales en cada valor de la fila
        $converted_row = array_map(function($value) {
            // Convertir caracteres especiales a una representación válida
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
?>
