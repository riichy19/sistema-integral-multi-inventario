<?php
include __DIR__ . '/../Conexion.php';

// Verificar si los valores de filtro están definidos
$filterType = isset($_POST['filterType']) ? $_POST['filterType'] : '';
$filterValue = isset($_POST['filterValue']) ? $_POST['filterValue'] : '';

// Verificar si los filtros tienen valores antes de construir la consulta
if (!empty($filterType) && !empty($filterValue)) {
    $sql = "SELECT * FROM impresoras WHERE $filterType LIKE '%$filterValue%'";
} else {
    // Si no hay filtros, realizar una consulta predeterminada (puedes ajustar esto según tus necesidades)
    $sql = "SELECT * FROM impresoras";
}

$result = $conn->query($sql);


if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>" . $row["id"] . "</td>
            <td>" . $row["marca"] . "</td>
            <td>" . $row["modelo"] . "</td>
            <td>" . $row["numSerie"] . "</td>
            <td>" . $row["uso"] . "</td>
            <td>" . $row["tipo"] . "</td>
            <td>" . $row["sucursal"] . "</td>
            <td>" . $row["area"] . "</td>
            <td><button class='small-button editar-button'>Editar</button></td>
            <td><button class='btn btn-danger eliminar-button' data-id='" . htmlspecialchars($row["id"]) . "'>Eliminar</button></td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='7'>No se encontraron registros</td></tr>";
}

$conn->close();
?>
