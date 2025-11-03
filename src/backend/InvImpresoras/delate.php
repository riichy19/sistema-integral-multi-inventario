<?php
include __DIR__ . '/../Conexion.php';

if (isset($_POST['id'])) {
    $id = $_POST['id'];

    // Preparar la consulta SQL para eliminar
    $sql = "DELETE FROM impresoras WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "Registro eliminado correctamente.";
    } else {
        echo "Error al eliminar el registro.";
    }

    $stmt->close();
} else {
    echo "ID no recibido.";
}

$conn->close();
?>
