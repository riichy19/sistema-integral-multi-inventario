<?php
include __DIR__ . '/../Conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recoger los datos del formulario
    $fecha = $_POST['fecha'] ?? null;
    $modelo = $_POST['modelo'] ?? null;
    $lecturaAntes = isset($_POST['lectAnte']) ? (int)$_POST['lectAnte'] : 0;
    $lecturaActual = isset($_POST['LectuActual']) ? (int)$_POST['LectuActual'] : 0;
    $diferencia = isset($_POST['dif']) ? (int)$_POST['dif'] : 0;
    $personalLectura = $_POST['PersoLectura'] ?? null;
    $actividad = $_POST['activi'] ?? null;
    $observaciones = $_POST['observa'] ?? null;
    

    // Preparar la consulta SQL
    $stmt = $conn->prepare("INSERT INTO ricohs (fecha, modelo, lecturaAntes, lecturaActual, diferencia, personalLectura, actividad, observaciones) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiiisss", $fecha, $modelo, $lecturaAntes, $lecturaActual, $diferencia, $personalLectura, $actividad, $observaciones);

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
