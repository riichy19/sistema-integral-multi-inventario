<?php
include __DIR__ . '/../Conexion.php';

$filterType = isset($_GET['field']) ? $_GET['field'] : '';
$filterValue = isset($_GET['query']) ? $_GET['query'] : '';
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$recordsPerPage = 16;
$offset = ($currentPage - 1) * $recordsPerPage;

// Campos válidos para los filtros
$validFields = ['carpetas', 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'noviembre', 'diciembre'];
if (!in_array($filterType, $validFields)) {
    $filterType = '';
}

// Consulta para contar el total de registros
$countQuery = "SELECT COUNT(*) as total FROM respaldoshis";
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
    $sql = "SELECT * FROM respaldoshis WHERE $filterType LIKE ? ORDER BY id ASC LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sii", $filterValue, $recordsPerPage, $offset);
} else {
    $sql = "SELECT * FROM respaldoshis ORDER BY id DESC LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $recordsPerPage, $offset);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>" . $row['id'] . "</td>
            <td>" . $row['carpetas'] . "</td>
            <td></td>
            <td><input type='checkbox' class='month-checkbox' data-id='" . $row['id'] . "' data-month='enero' " . ($row['enero'] ? "checked" : "") . "></td>
            <td><input type='checkbox' class='month-checkbox' data-id='" . $row['id'] . "' data-month='febrero' " . ($row['febrero'] ? "checked" : "") . "></td>
            <td><input type='checkbox' class='month-checkbox' data-id='" . $row['id'] . "' data-month='marzo' " . ($row['marzo'] ? "checked" : "") . "></td>
            <td><input type='checkbox' class='month-checkbox' data-id='" . $row['id'] . "' data-month='abril' " . ($row['abril'] ? "checked" : "") . "></td>
            <td><input type='checkbox' class='month-checkbox' data-id='" . $row['id'] . "' data-month='mayo' " . ($row['mayo'] ? "checked" : "") . "></td>
            <td><input type='checkbox' class='month-checkbox' data-id='" . $row['id'] . "' data-month='junio' " . ($row['junio'] ? "checked" : "") . "></td>
            <td><input type='checkbox' class='month-checkbox' data-id='" . $row['id'] . "' data-month='julio' " . ($row['julio'] ? "checked" : "") . "></td>
            <td><input type='checkbox' class='month-checkbox' data-id='" . $row['id'] . "' data-month='agosto' " . ($row['agosto'] ? "checked" : "") . "></td>
            <td><input type='checkbox' class='month-checkbox' data-id='" . $row['id'] . "' data-month='septiembre' " . ($row['septiembre'] ? "checked" : "") . "></td>
            <td><input type='checkbox' class='month-checkbox' data-id='" . $row['id'] . "' data-month='octubre' " . ($row['octubre'] ? "checked" : "") . "></td>
            <td><input type='checkbox' class='month-checkbox' data-id='" . $row['id'] . "' data-month='noviembre' " . ($row['noviembre'] ? "checked" : "") . "></td>
            <td><input type='checkbox' class='month-checkbox' data-id='" . $row['id'] . "' data-month='diciembre' " . ($row['diciembre'] ? "checked" : "") . "></td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='12'>No se encontraron registros</td></tr>";
}

$conn->close();
?>
