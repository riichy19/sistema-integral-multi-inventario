<?php
include '../Conexion.php';

// Consulta SQL para obtener la suma de precio1 por fecha para el proveedor "telcel"
$sql = "SELECT fecha, SUM(precio1) AS total_precio1 
        FROM compras 
        WHERE proveedor1 = 'pedidos.com' 
        AND YEAR(fecha) = 2025 -- Filtrar solo el año 2025
        GROUP BY fecha;";

$result = $conn->query($sql);

$data = array();
$total_precio1 = 0;

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $data[] = $row;
        $total_precio1 += $row['total_precio1']; // Sumar el precio total
    }
} 

// Agregar la suma total de precio1 a los datos retornados
$response = array(
    'data' => $data,
    'total_precio1' => $total_precio1
);

// Retornar los datos en formato JSON
echo json_encode($response);

$conn->close();?>
