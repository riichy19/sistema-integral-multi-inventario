<?php
include __DIR__ . '/../Conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['Edit_id'];
    $ip = trim($_POST['Edit_nombreIP']);
    $observaciones = trim($_POST['Edit_observa']);

    // Consulta para actualizar el registro
    $sql = "UPDATE ips SET ip = ?, observaciones = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $ip, $observaciones, $id);  // "ssi" = string, string, int

    if ($stmt->execute()) {
        echo "Registro actualizado exitosamente";
    } else {
        echo "Error actualizando el registro: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Método no permitido";
}
