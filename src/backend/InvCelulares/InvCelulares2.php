<?php
include __DIR__ . '/../Conexion.php';

$filterType = isset($_GET['field']) ? $_GET['field'] : '';
$filterValue = isset($_GET['query']) ? $_GET['query'] : '';
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$recordsPerPage = 3;
$offset = ($currentPage - 1) * $recordsPerPage;

// Campos válidos para los filtros
$validFields = ['responsable', 'sucursal', 'modelo', 'Numtel', 'imei', 'ns', 'plan', 'descripcionPlan'];
if (!in_array($filterType, $validFields)) {
    $filterType = '';
}

// Consulta para contar el total de registros
$countQuery = "SELECT COUNT(*) as total FROM celulares";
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
    $sql = "SELECT * FROM celulares WHERE $filterType LIKE ? ORDER BY id ASC LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sii", $filterValue, $recordsPerPage, $offset);
} else {
    $sql = "SELECT * FROM celulares ORDER BY id DESC LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $recordsPerPage, $offset);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['responsable']}</td>
            <td>{$row['sucursal']}</td>
            <td>{$row['modelo']}</td>
            <td>{$row['Numtel']}</td>
            <td>{$row['imei']}</td>
            <td>{$row['ns']}</td>
            <td>{$row['plan']}</td>
            <td>{$row['descripcionPlan']}</td>
            <td><button class='btn btn-secondary btn-sm editar-button' data-id='{$row['id']}'>Editar</button></td>
            <td><button class='btn btn-danger btn-sm eliminar-button' data-id='{$row['id']}'>Eliminar</button></td>
            <td><a href='../src/backend/InvCelulares/generarCel_pdf.php?id={$row['id']}' target='_blank'>
                <img src='img/pdf.png' width='47px' height='47px'></a></td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='12'>No se encontraron registros</td></tr>";
}

$stmt->close();
$conn->close();
?>
