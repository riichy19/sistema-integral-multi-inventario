<?php
include __DIR__ . '/../Conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recoger los datos del formulario
    $fecha = $_POST['fecha'];
    $motivo = $_POST['motivo'];
    $Nformateos = $_POST['numFormateos'];
    $fechaformateos = $_POST['fechFormateos'];
    $area = $_POST['area'];
    $personal = $_POST['personal'];
    $sucursal = $_POST['lugar_estado']; // Cambiar a $sucursal para mantener consistencia

    // Preparar la consulta para insertar un nuevo registro en la tabla 'historial'
    $stmt = $conn->prepare("INSERT INTO historial (fecha, motivo, Nformateos, fechaformateos, area, personal, sucursal) VALUES (?, ?, ?, ?, ?, ?, ?)");

    // Verificar si la consulta fue preparada correctamente
    if (!$stmt) {
        echo "Error preparando la consulta: " . $conn->error;
        exit;
    }

    // Enlazar parámetros y ejecutar la consulta
    $stmt->bind_param("ssissss", $fecha, $motivo, $Nformateos, $fechaformateos, $area, $personal, $sucursal);

    if ($stmt->execute()) {
        echo "Nuevo registro creado exitosamente";
    } else {
        echo "Error en la ejecución de la consulta: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
