<?php
include __DIR__ . '/../Conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Preparar la consulta: no incluimos el id porque es auto_increment
    $stmt = $conn->prepare("INSERT INTO nobreaks (Funciona, Modelo, NumSerie, area, sucursal, fechaBaterias) VALUES (?, ?, ?, ?, ?, ?)");

    // Verificar si la preparación de la consulta fue exitosa
    if (!$stmt) {
        die("Error en la preparación de la consulta: " . $conn->error);
    }

    $stmt->bind_param("ssssss", $Funciona, $Modelo, $NumSerie, $area, $sucursal, $fechaBaterias);

    // Recoger los datos del formulario
    $Funciona = $_POST['enfuncion'];
    $Modelo = $_POST['modelo'];
    $NumSerie = $_POST['nuSerie'];
    $area = $_POST['area'];
    $sucursal = $_POST['sucursal'];
    $fechaBaterias = $_POST['cambiBateria'];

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
