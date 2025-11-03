<?php
include __DIR__ . '/../Conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validar que el dato no esté vacío
    if (!empty($_POST['nombreCarpe'])) {
        $carpetas = trim($_POST['nombreCarpe']); // Eliminar espacios en blanco innecesarios

        // Preparar la consulta SQL
        $stmt = $conn->prepare("INSERT INTO respaldoshis (carpetas) VALUES (?)");
        $stmt->bind_param("s", $carpetas);

        // Ejecutar la consulta
        if ($stmt->execute()) {
            http_response_code(200);
            echo json_encode(["message" => "Nuevo registro creado exitosamente"]);
        } else {
            http_response_code(500); // Error del servidor
            echo json_encode(["message" => "Error al insertar: " . $stmt->error]);
        }

        // Cerrar conexión
        $stmt->close();
    } else {
        http_response_code(400); // Error del cliente
        echo json_encode(["message" => "El campo 'nombreCarpe' es obligatorio."]);
    }

    $conn->close();
} else {
    http_response_code(405); // Método no permitido
    echo json_encode(["message" => "Método no permitido"]);
}
?>
