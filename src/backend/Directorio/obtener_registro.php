<?php
include __DIR__ . '/../Conexion.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "SELECT id, nombre, puesto, ext, celular, correo, area, lugar_estado FROM directorio WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        echo json_encode(['success' => true, 'data' => $data]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Registro no encontrado.']);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'ID no proporcionado.']);
}

$conn->close();
?>
