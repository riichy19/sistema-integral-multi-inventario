<?php

// Conexión a la base de datos
include __DIR__ . '/../Conexion.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Obtener datos del formulario
    $responsable = $_POST["responsa"];
    $sucursal = $_POST["sucursal"];
    $modelo = $_POST["modelo"];
    $Numtel = $_POST["numerotel"];
    $imei = $_POST["imei"];
    $ns = $_POST["numeroSerie"];
    $plan = $_POST["planDatos"];
    $descripcionPlan = $_POST["Edit_descripcion"];

    // Preparar y ejecutar la consulta SQL
    $sql = "INSERT INTO celulares (responsable, sucursal, modelo, Numtel, imei, ns, plan, descripcionPlan)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssss", $responsable, $sucursal, $modelo, $Numtel, $imei, $ns, $plan, $descripcionPlan);

    if ($stmt->execute()) {
        echo "Registro insertado correctamente";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $stmt->close();
    $conn->close();
}
?>
