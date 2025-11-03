<?php
include '../Conexion.php';

// Consulta SQL para obtener la suma de los precios del año actual
$sql = "SELECT 
            SUM(COALESCE(precio1, 0)) AS total_precio1,
            SUM(COALESCE(precio2, 0)) AS total_precio2,
            SUM(COALESCE(precio3, 0)) AS total_precio3
        FROM compras
        WHERE YEAR(fecha) = 2025"; // Filtrar solo los registros del año actual

$result = $conn->query($sql);

// Inicializar las variables
$precio_proveedor1 = 0;
$precio_proveedor2 = 0;
$precio_proveedor3 = 0;

// Verificar si la consulta devolvió resultados
if ($result->num_rows > 0) {
    // Obtener la suma total de cada precio
    $row = $result->fetch_assoc();
    $precio_proveedor1 = $row['total_precio1'] ?? 0;
    $precio_proveedor2 = $row['total_precio2'] ?? 0;
    $precio_proveedor3 = $row['total_precio3'] ?? 0;
}

// Datos para las gráficas
$data = [
    'Proveedor 1' => $precio_proveedor1,
    'Proveedor 2' => $precio_proveedor2,
    'Proveedor 3' => $precio_proveedor3
];

// Devolver los datos en formato JSON
echo json_encode($data);
?>
