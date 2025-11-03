<?php
include __DIR__ . '/../Conexion.php';

$response = array();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $puesto = $_POST['puesto'];
    $ext = $_POST['ext'];
    $celular = $_POST['celular'];
    $correo = $_POST['correo'];
    $area = $_POST['area'];
    $lugar_estado = $_POST['lugar_estado'];

    $query = "INSERT INTO directorio (nombre, puesto, ext, celular, correo, area, lugar_estado) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    
    if ($stmt) {
        $stmt->bind_param("sssssss", $nombre, $puesto, $ext, $celular, $correo, $area, $lugar_estado);

        if ($stmt->execute()) {
            $response['success'] = true;
        } else {
            $response['success'] = false;
            $response['message'] = "Error al ejecutar la consulta: " . $stmt->error;
        }

        $stmt->close();
    } else {
        $response['success'] = false;
        $response['message'] = "Error al preparar la consulta: " . $conn->error;
    }

    $conn->close();
} else {
    $response['success'] = false;
    $response['message'] = "Método de solicitud no válido.";
}

// Asegúrate de enviar la respuesta en formato JSON
header('Content-Type: application/json');
echo json_encode($response);
?>
