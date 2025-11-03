<?php

// Conexión a la base de datos
include __DIR__ . '/../Conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Obtener datos del formulario
    $nombre = $_POST["nombrecomple"];
    $correo = $_POST["correoelect"];
    $correo1 = $_POST["primero"];
    $correo2 = $_POST["segundo"];
    $correo3 = $_POST["tercero"];
    $contrasena = $_POST["contrasena"];
    $observaciones = $_POST["observa"];

    // Preparar y ejecutar la consulta SQL
    $sql = "INSERT INTO correocontra (nombre, correo, correo1, correo2, correo3, contrasena, observaciones)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $nombre, $correo, $correo1, $correo2, $correo3, $contrasena, $observaciones);

    if ($stmt->execute()) {
        echo "Registro insertado correctamente";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $stmt->close();
    $conn->close();
}
?>
