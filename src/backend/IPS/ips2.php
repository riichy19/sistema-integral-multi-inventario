<?php
include __DIR__ . '/../Conexion.php';

$filterType = isset($_GET['field']) ? $_GET['field'] : '';
$filterValue = isset($_GET['query']) ? $_GET['query'] : '';
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$recordsPerPage = 7;
$offset = ($currentPage - 1) * $recordsPerPage;

// Campos válidos para los filtros
$validFields = ['ip', 'face', 'insta', 'youtube', 'vip', 'observaciones'];
if (!in_array($filterType, $validFields)) {
    $filterType = '';
}

// Consulta para contar el total de registros
$countQuery = "SELECT COUNT(*) as total FROM ips";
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
    $sql = "SELECT * FROM ips WHERE $filterType LIKE ? ORDER BY id ASC LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sii", $filterValue, $recordsPerPage, $offset);
} else {
    $sql = "SELECT * FROM ips ORDER BY id DESC LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $recordsPerPage, $offset);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>" . $row['id'] . "</td>
            <td>" . $row['ip'] . "</td>
            <td>" . $row["observaciones"] . "</td>
            <td><input type='checkbox' class='month-checkbox' data-id='" . $row['id'] . "' data-month='face' " . ($row['face'] ? "checked" : "") . "></td>
            <td><input type='checkbox' class='month-checkbox' data-id='" . $row['id'] . "' data-month='insta' " . ($row['insta'] ? "checked" : "") . "></td>
            <td><input type='checkbox' class='month-checkbox' data-id='" . $row['id'] . "' data-month='youtube' " . ($row['youtube'] ? "checked" : "") . "></td>
            <td><input type='checkbox' class='month-checkbox' data-id='" . $row['id'] . "' data-month='vip' " . ($row['vip'] ? "checked" : "") . "></td>
            <td><button class='btn btn-secondary btn-sm editar-button'>Editar</button></td>
            <td><button class='btn btn-danger btn-sm eliminar-button' data-id='" . htmlspecialchars($row["id"]) . "'>Eliminar</button></td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='12'>No se encontraron registros</td></tr>";
}

$conn->close();
?>
