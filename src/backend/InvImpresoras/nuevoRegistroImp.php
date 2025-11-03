<?php
include __DIR__ . '/../Conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recoger los datos del formulario
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];
    $numSerie = $_POST['NuSerie'];
    $uso = $_POST['enUso'];
    $tipo = $_POST['tipo'];
    $sucursal = $_POST['sucursal'];
    $area = $_POST['area'];

    // Preparar la consulta SQL
    $stmt = $conn->prepare("INSERT INTO impresoras (marca, modelo, numSerie, uso, tipo, sucursal, area) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $marca, $modelo, $numSerie, $uso, $tipo, $sucursal, $area);

    // Ejecutar la consulta
    if ($stmt->execute()) {
        echo "Nuevo registro creado exitosamente";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Cerrar la conexión
    $stmt->close();
    $conn->close();
}
?>
