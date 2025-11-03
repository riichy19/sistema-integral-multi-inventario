<?php
include 'Conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recoger los datos del formulario y escapar para evitar inyecciones SQL
    $id = $conn->real_escape_string($_POST['id']);
    $nombre_equipo = $conn->real_escape_string($_POST['NoQuipo']);
    $responsable_equipo = $conn->real_escape_string($_POST['resEquipo']);
    $responsable_mante = $conn->real_escape_string($_POST['resMante']);
    $fecha_1erMant = $conn->real_escape_string($_POST['1mante']);
    $estado = $conn->real_escape_string($_POST['estado1Mante']);
    $fecha_2doMant = $conn->real_escape_string($_POST['2mante']);
    $estado2 = $conn->real_escape_string($_POST['2estadoMante']);
    $observaciones = $conn->real_escape_string($_POST['observa']);

    // Preparar y ejecutar la consulta SQL
    $sql = "INSERT INTO mantenimientosprev (id, nombre_equipo, responsable_equipo, responsable_mante, fecha_1erMant, estado, fecha_2doMant, estado2, observaciones) 
    VALUES ('$id', '$nombre_equipo', '$responsable_equipo', '$responsable_mante', '$fecha_1erMant', '$estado', '$fecha_2doMant', '$estado2', '$observaciones')";

    if ($conn->query($sql) === TRUE) {
        echo "Nuevo registro creado exitosamente";
    } else {
        echo "Error al insertar el registro: " . $conn->error . "<br>Consulta SQL: " . $sql;
    }

    // Cerrar la conexión
    $conn->close();
}
?>
