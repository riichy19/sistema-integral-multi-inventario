<?php
include 'Conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $column = $_POST['column'];
    $isChecked = $_POST['isChecked'];

    // Validar que la columna es una de las permitidas
    $validColumns = ['face', 'insta', 'youtube', 'vip'];
    if (!in_array($column, $validColumns)) {
        echo "Columna no válida";
        exit;
    }

    // Preparar y ejecutar la consulta para actualizar
    $sql = "UPDATE ips SET $column = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $isChecked, $id);

    if ($stmt->execute()) {
        echo "Actualización exitosa";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Método no permitido";
}
