<?php
include __DIR__ . '/../Conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['nombreIP'])) {
        $carpetas = trim($_POST['nombreIP']);
        $observa = trim($_POST['observa']);

        // Preparar la consulta SQL para insertar IP y observaciones
        $stmt = $conn->prepare("INSERT INTO ips (ip, observaciones) VALUES (?, ?)");
        $stmt->bind_param("ss", $carpetas, $observa);

        if ($stmt->execute()) {
            http_response_code(200);
            echo json_encode(["message" => "Nuevo registro creado exitosamente"]);
        } else {
            http_response_code(500);
            echo json_encode(["message" => "Error al insertar: " . $stmt->error]);
        }

        $stmt->close();
    } else {
        http_response_code(400);
        echo json_encode(["message" => "El campo 'nombreIP' es obligatorio."]);
    }

    $conn->close();
} else {
    http_response_code(405);
    echo json_encode(["message" => "Método no permitido"]);
}
?>
