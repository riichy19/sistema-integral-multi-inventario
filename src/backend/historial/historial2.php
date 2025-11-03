<?php
include __DIR__ . '/../Conexion.php';

$filterType = isset($_GET['field']) ? $_GET['field'] : '';
$filterValue = isset($_GET['query']) ? $_GET['query'] : '';
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$recordsPerPage = 8;
$offset = ($currentPage - 1) * $recordsPerPage;

// Campos válidos para los filtros
$validFields = ['fecha', 'motivo', 'Nformateos', 'fechaformateos', 'area', 'personal', 'sucursal'];
if (!in_array($filterType, $validFields)) {
    $filterType = '';
}

// Consulta para contar el total de registros
$countQuery = "SELECT COUNT(*) as total FROM historial";
if (!empty($filterType) && !empty($filterValue)) {
    $countQuery .= " WHERE $filterType LIKE ?";
    $countStmt = $conn->prepare($countQuery);
    $filterValue = "%$filterValue%";
    $countStmt->bind_param("s", $filterValue);
} else {
    $countStmt = $conn->prepare($countQuery);
}

$countStmt->execute();
$countResult = $countStmt->get_result();
$totalRecords = $countResult->fetch_assoc()['total'];
$totalPages = ceil($totalRecords / $recordsPerPage);
$countStmt->close();

// Consulta principal con filtros y paginación
if (!empty($filterType) && !empty($filterValue)) {
    $sql = "SELECT * FROM historial WHERE $filterType LIKE ? ORDER BY id ASC LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sii", $filterValue, $recordsPerPage, $offset);
} else {
    $sql = "SELECT * FROM historial ORDER BY id DESC LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $recordsPerPage, $offset);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>" . $row["fecha"] . "</td>
            <td>" . $row["motivo"] . "</td>
            <td>" . $row["Nformateos"] . "</td>
            <td>" . $row["fechaformateos"] . "</td>
            <td>" . $row["area"] . "</td>
            <td>" . $row["personal"] . "</td>
            <td>" . $row["Sucursal"] . "</td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='9'>No se encontraron registros</td></tr>";
}
$conn->close();
?>
