<?php
// Incluir la conexión a la base de datos
include __DIR__ . '/../Conexion.php';

// Verificar si se recibió el ID del registro a eliminar
if (isset($_POST['id'])) {
    $id = $_POST['id'];

    // Preparar la consulta SQL para eliminar el registro
    $sql = "DELETE FROM mantenimientosprev WHERE id = ?";
    
    // Preparar la declaración
    if ($stmt = $conn->prepare($sql)) {
        // Enlazar el parámetro
        $stmt->bind_param('i', $id);

        // Ejecutar la consulta
        if ($stmt->execute()) {
            echo "Registro eliminado exitosamente.";
        } else {
            echo "Error al eliminar el registro: " . $conn->error;
        }

        // Cerrar la declaración
        $stmt->close();
    } else {
        echo "Error en la preparación de la consulta: " . $conn->error;
    }
} else {
    echo "No se recibió el ID del registro.";
}

// Cerrar la conexión
$conn->close();
?>
