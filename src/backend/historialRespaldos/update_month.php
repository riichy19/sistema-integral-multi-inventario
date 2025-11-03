<?php
include __DIR__ . '/../Conexion.php';

// Obtener los datos enviados desde el formulario (AJAX)
$id = $_POST['id'];
$month = $_POST['month'];
$value = $_POST['value'];

// Actualizar el mes correspondiente en la base de datos
$sql = "UPDATE respaldoshis SET $month = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('ii', $value, $id);

if ($stmt->execute()) {
    echo "Registro actualizado con éxito";
} else {
    echo "Error al actualizar el registro";
}

$stmt->close();
$conn->close();
?>
