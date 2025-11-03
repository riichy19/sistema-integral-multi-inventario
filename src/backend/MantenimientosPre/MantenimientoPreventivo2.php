<?php
include __DIR__ . '/../Conexion.php';

// Parámetros para la búsqueda
$searchField = isset($_GET['field']) ? $_GET['field'] : 'id';
$searchQuery = isset($_GET['query']) ? $_GET['query'] : '';

// Validar el campo de búsqueda
$validFields = ['id', 'nombre_equipo', 'responsable_equipo', 'responsable_mante', 'estado', 'estado2'];
if (!in_array($searchField, $validFields)) {
    $searchField = 'id';
}

// Parámetros para la paginación
$registrosPorPagina = 6;  // Mostrar 10 registros por página
$paginaActual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$offset = ($paginaActual - 1) * $registrosPorPagina;

// Consultar el total de registros para la paginación
$sqlTotal = "SELECT COUNT(*) as total FROM mantenimientosprev";
if (!empty($searchQuery)) {
    $sqlTotal .= " WHERE $searchField LIKE ?";
    $stmtTotal = $conn->prepare($sqlTotal);
    $searchParam = "%$searchQuery%";
    $stmtTotal->bind_param("s", $searchParam);
} else {
    $stmtTotal = $conn->prepare($sqlTotal);
}

$stmtTotal->execute();
$resultTotal = $stmtTotal->get_result();
$totalRegistros = $resultTotal->fetch_assoc()['total'];
$totalPaginas = ceil($totalRegistros / $registrosPorPagina);

$stmtTotal->close();

// Consulta SQL principal con búsqueda y paginación
$query = "SELECT * FROM mantenimientosprev";
if (!empty($searchQuery)) {
    $query .= " WHERE $searchField LIKE ? ORDER BY id DESC LIMIT ?, ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sii", $searchParam, $offset, $registrosPorPagina);
} else {
    $query .= " ORDER BY id DESC LIMIT ?, ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $offset, $registrosPorPagina);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>" . $row["id"] . "</td>
            <td>" . $row["nombre_equipo"] . "</td>
            <td>" . $row["responsable_equipo"] . "</td>
            <td>" . $row["responsable_mante"] . "</td>
            <td>" . $row["fecha_1erMant"] . "</td>
            <td>" . $row["estado"] . "</td>
            <td>" . $row["fecha_2doMant"] . "</td>
            <td>" . $row["estado2"] . "</td>
            <td>" . $row["observaciones"] . "</td>
            <td><button class='btn btn-secondary btn-sm editar-button'>Editar</button></td>
            <td><button class='btn btn-danger btn-sm eliminar-button' data-id='" . htmlspecialchars($row["id"]) . "'>Eliminar</button></td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='12'>No se encontraron registros</td></tr>";
}

$conn->close();
?>
