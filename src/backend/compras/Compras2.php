<?php
include __DIR__ . '/../Conexion.php';

$filterType = isset($_GET['field']) ? $_GET['field'] : '';
$filterValue = isset($_GET['query']) ? $_GET['query'] : '';
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$recordsPerPage = 11;
$offset = ($currentPage - 1) * $recordsPerPage;

// Campos válidos para los filtros
$validFields = ['fecha', 'articulo', 'articulo_comprados', 'proveedor1', 'precio1', 'proveedor2', 'precio2', 'proveedor3', 'precio3', 'precio_total', 'tipo_de_producto', 'empresa', 'area', 'usuario', 'observaciones'];
if (!in_array($filterType, $validFields)) {
    $filterType = '';
}

// Consulta para contar el total de registros
$countQuery = "SELECT COUNT(*) as total FROM compras";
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
    $sql = "SELECT * FROM compras WHERE $filterType LIKE ? ORDER BY id ASC LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sii", $filterValue, $recordsPerPage, $offset);
} else {
    $sql = "SELECT * FROM compras ORDER BY id DESC LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $recordsPerPage, $offset);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>" . $row["id"] . "</td>
            <td>" . $row["fecha"] . "</td>
            <td>" . $row["articulo"] . "</td>
            <td>" . $row["articulos_comprados"] . "</td>
            <td>" . $row["proveedor1"] . "</td>
            <td>" . $row["precio1"] . "</td>
            <td>" . $row["precio_total"] . "</td>
            <td>" . $row["proveedor2"] . "</td>
            <td>" . $row["precio2"] . "</td>
            <td>" . $row["proveedor3"] . "</td>
            <td>" . $row["precio3"] . "</td>
            <td>" . $row["tipo_de_producto"] . "</td>
            <td>" . $row["empresa"] . "</td>
            <td>" . $row["area"] . "</td>
            <td>" . $row["usuario"] . "</td>
            <td>" . $row["observaciones"] . "</td>
            
            <td><button class='btn btn-secondary btn-sm editar-button'>Editar</button></td>
            <td><button class='btn btn-danger btn-sm eliminar-button' data-id='" . htmlspecialchars($row["id"]) . "'>Eliminar</button></td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='9'>No se encontraron registros</td></tr>";
}
$conn->close();
?>
