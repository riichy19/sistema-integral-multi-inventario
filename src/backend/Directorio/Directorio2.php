<?php
session_start();
if (!isset($_SESSION['nombre'])) {
    header('Location: ../../login.html');
    exit();
}
$nombre = $_SESSION['nombre'];

include __DIR__ . '/../Conexion.php';

// Obtener los parámetros de búsqueda
$searchField = isset($_GET['field']) ? $_GET['field'] : 'id'; // Valor predeterminado
$searchQuery = isset($_GET['query']) ? $_GET['query'] : '';

// Validar el campo de búsqueda
$validFields = ['nombre', 'id', 'puesto', 'ext', 'celular', 'correo', 'area', 'lugar_estado'];
if (!in_array($searchField, $validFields)) {
    $searchField = 'id'; // Valor predeterminado si el campo no es válido
}

// Consulta SQL con orden
$query = "SELECT id, nombre, puesto, ext, celular, correo, area, lugar_estado FROM directorio";
if (!empty($searchQuery)) {
    $query .= " WHERE $searchField LIKE ? ORDER BY id DESC"; // Ordenar por ID ascendente
    $stmt = $conn->prepare($query);
    $searchQuery = "%$searchQuery%";
    $stmt->bind_param("s", $searchQuery);
} else {
    $query .= " ORDER BY id DESC"; // Ordenar por ID ascendente
    $stmt = $conn->prepare($query);
}

// Ejecutar la consulta
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['nombre']}</td>
                <td>{$row['puesto']}</td>
                <td>{$row['ext']}</td>
                <td>{$row['celular']}</td>
                <td>{$row['correo']}</td>
                <td>{$row['area']}</td>
                <td>{$row['lugar_estado']}</td>
                <td><button class='btn btn-secondary btn-sm editar-button' data-id='{$row['id']}'>Editar</button></td>
                <td><button class='btn btn-danger btn-sm eliminar-button' data-id='{$row['id']}'>Eliminar</button></td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='10'>No hay registros</td></tr>";
}

$stmt->close();
$conn->close();
?>
