<?php
include '../Conexion.php';

// Consulta SQL para obtener la suma de precio1 por fecha para los proveedores "AT&T" y "Telcel" solo del año 2025
$sql = "SELECT fecha, 
            SUM(CASE WHEN proveedor1 = 'AT&T' THEN precio1 ELSE 0 END) AS total_precio_attt, 
            SUM(CASE WHEN proveedor1 = 'Telcel' THEN precio1 ELSE 0 END) AS total_precio_telcel
        FROM compras
        WHERE proveedor1 IN ('AT&T', 'Telcel') 
            AND YEAR(fecha) = 2025 -- Filtrar solo el año 2025
        GROUP BY fecha;";

$result = $conn->query($sql);

$data = array();
$total_precio_attt = 0;
$total_precio_telcel = 0;

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $data[] = $row;
        $total_precio_attt += $row['total_precio_attt']; // Sumar el total de AT&T
        $total_precio_telcel += $row['total_precio_telcel']; // Sumar el total de Telcel
    }
}

// Agregar la suma total de precios a los datos retornados
$response = array(
    'data' => $data,
    'total_precio_attt' => $total_precio_attt,
    'total_precio_telcel' => $total_precio_telcel
);

// Retornar los datos en formato JSON
echo json_encode($response);

$conn->close();
?>
