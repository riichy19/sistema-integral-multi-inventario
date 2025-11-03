<?php
include __DIR__ . '/../Conexion.php';

$filterType = isset($_GET['filterType']) ? $_GET['filterType'] : '';
$filterValue = isset($_GET['filterValue']) ? $_GET['filterValue'] : '';

// Mapeo de valores del filtro a nombres de columnas en la base de datos
$filterMap = [
    'Id' =>'id',
    'Articulo' => 'articulo',
    'comprados' => 'articulos_comprados',
    'empresa' => 'empresa',
    'area' => 'area',
    'fecha' => 'fecha',
    'tiProducto' => 'tipo_de_producto',
    'Proveedor' => 'proveedor1',
    'precioUno' => 'precio1'
];

if (array_key_exists($filterType, $filterMap)) {
    $column = $filterMap[$filterType];
    $sql = "SELECT * FROM compras WHERE $column LIKE '%$filterValue%'";
} else {
    $sql = "SELECT * FROM compras"; // Por defecto, consulta sin filtro
}

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>" . htmlspecialchars($row["id"]) . "</td>
            <td>" . htmlspecialchars($row["fecha"]) . "</td>
            <td>" . htmlspecialchars($row["articulo"]) . "</td>
            <td>" . htmlspecialchars($row["articulos_comprados"]) . "</td>
            <td>" . htmlspecialchars($row["proveedor1"]) . "</td>
            <td>" . htmlspecialchars($row["precio1"]) . "</td>
            <td>" . htmlspecialchars($row["precio_total"]) . "</td>

            <td>" . htmlspecialchars($row["proveedor2"]) . "</td>
            <td>" . htmlspecialchars($row["precio2"]) . "</td>
            <td>" . htmlspecialchars($row["proveedor3"]) . "</td>
            <td>" . htmlspecialchars($row["precio3"]) . "</td>
            <td>" . htmlspecialchars($row["tipo_de_producto"]) . "</td>
            <td>" . htmlspecialchars($row["empresa"]) . "</td>
            <td>" . htmlspecialchars($row["area"]) . "</td>
            <td>" . htmlspecialchars($row["usuario"]) . "</td>
            <td>" . htmlspecialchars($row["observaciones"]) . "</td>
            <td><button class='small-button editar-button'>Editar</button></td>
            <td><button class='btn btn-danger eliminar-button' data-id='" . htmlspecialchars($row["id"]) . "'>Eliminar</button></td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='9'>No se encontraron registros</td></tr>";
}

$conn->close();
?>
