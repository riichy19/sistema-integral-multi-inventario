<?php
// Incluir la conexión a la base de datos
include __DIR__ . '/../Conexion.php';

// Obtener los datos del formulario
$id = $_POST['id'];
$nuevo_estado = $_POST['nuevo_estado'];
$observacion = $_POST['observacion'] ?? ''; // Observación opcional

// Validar que los datos necesarios estén presentes
if (!empty($id) && !empty($nuevo_estado)) {
    // Actualizar el estado y la observación
    $sql = "UPDATE tickets SET estado = ?, observacion = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $nuevo_estado, $observacion, $id);

    if ($stmt->execute()) {
        $response = ['success' => true];
    } else {
        $response = ['success' => false];
    }

    $stmt->close();
} else {
    $response = ['success' => false];
}

$conn->close();

// Devolver respuesta JSON
header('Content-Type: application/json');
echo json_encode($response);
?>
