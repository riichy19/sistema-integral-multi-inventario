<?php
include __DIR__ . '/../Conexion.php';

// Verificar si los valores de filtro están definidos
$filterType = isset($_POST['filterType']) ? $_POST['filterType'] : '';
$filterValue = isset($_POST['filterValue']) ? $_POST['filterValue'] : '';


// Definir las columnas permitidas para filtrar
$allowedFilters = ['personal', 'area', 'id'];

// Verificar si el filtro es válido
if (in_array($filterType, $allowedFilters) && !empty($filterValue)) {
    // Preparar la consulta para evitar inyección SQL
    $sql = "SELECT * FROM historial WHERE $filterType LIKE ?";
    $stmt = $conn->prepare($sql);
    $likeFilterValue = "%" . $filterValue . "%";
    $stmt->bind_param("s", $likeFilterValue);
} else {
    // Si no hay filtros o el filtro no es válido, realizar una consulta predeterminada
    $sql = "SELECT * FROM historial";
    $stmt = $conn->prepare($sql);
}

// Ejecutar la consulta
$stmt->execute();
$result = $stmt->get_result();

// Mostrar los resultados en la tabla
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>" . $row["fecha"] . "</td>
            <td>" . $row["motivo"] . "</td>
            <td>" . $row["Nformateos"] . "</td>
            <td>" . $row["fechaformateos"] . "</td>
            <td>" . $row["area"] . "</td>
            <td>" . $row["personal"] . "</td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='9'>No se encontraron registros</td></tr>";
}

$stmt->close();
$conn->close();
?>
