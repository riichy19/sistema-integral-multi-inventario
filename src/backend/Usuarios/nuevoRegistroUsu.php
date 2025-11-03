<?php
include __DIR__ . '/../Conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Preparar la consulta de inserción
    $stmt = $conn->prepare("INSERT INTO empleados (id, nombre, usuario, contrasena, nivel) VALUES (?, ?, ?, ?, ?)");

    // Verificar si la preparación de la consulta fue exitosa
    if (!$stmt) {
        die("Error en la preparación de la consulta: " . $conn->error);
    }

    // Recoger los datos del formulario
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];
    $nivel = $_POST['nivel'];

    $stmt->bind_param("sssss", $id, $nombre, $usuario, $contrasena, $nivel);

    // Ejecutar la consulta y verificar si fue exitosa
    if ($stmt->execute()) {
        echo "Nuevo registro creado exitosamente";
    } else {
        echo "Error en la ejecución de la consulta: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
