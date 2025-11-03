<?php
include __DIR__ . '/../Conexion.php';

// Verificar si se ha enviado una solicitud POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener los datos del formulario
    $id = isset($_POST['id']) ? $_POST['id'] : null;
    $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : '';
    $puesto = isset($_POST['puesto']) ? $_POST['puesto'] : '';
    $ext = isset($_POST['ext']) ? $_POST['ext'] : '';
    $celular = isset($_POST['celular']) ? $_POST['celular'] : '';
    $correo = isset($_POST['correo']) ? $_POST['correo'] : '';
    $area = isset($_POST['area']) ? $_POST['area'] : '';
    $lugar_estado = isset($_POST['lugar_estado']) ? $_POST['lugar_estado'] : '';

    // Validar los datos
    if ($id && $nombre && $puesto && $ext && $celular && $correo && $area && $lugar_estado) {
        // Preparar la consulta de actualización
        $query = "UPDATE directorio SET nombre = ?, puesto = ?, ext = ?, celular = ?, correo = ?, area = ?, lugar_estado = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sssssssi", $nombre, $puesto, $ext, $celular, $correo, $area, $lugar_estado, $id);

        // Ejecutar la consulta
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Actualización exitosa']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al actualizar el registro']);
        }

        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
    }

    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Método de solicitud no permitido']);
}
?>
