<?php
include 'Conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['Edit_id'];
    $nombre_equipo = $_POST['Edit_NoQuipo'];
    $responsable_equipo = $_POST['Edit_resEquipo'];
    $responsable_mante = $_POST['Edit_resMante'];
    $fecha_1erMant = $_POST['Edit_1mante'];
    $estado = $_POST['Edit_estado1Mante'];
    $fecha_2doMant = $_POST['Edit_2mante'];
    $estado2 = $_POST['Edit_2estadoMante'];
    $observaciones = $_POST['Edit_observa'];
    // Verificar si se están recibiendo los datos
    echo "ID: $id, nombre_equipo: $nombre_equipo, responsable_equipo: $responsable_equipo, responsable_mante: $responsable_mante, fecha_1erMant: $fecha_1erMant, estado: $estado, fecha_2doMant: $fecha_2doMant, estado2: $estado2, observaciones: $observaciones";

    $sql = "UPDATE mantenimientosprev SET 
            nombre_equipo = '$nombre_equipo',
            responsable_equipo = '$responsable_equipo', 
            responsable_mante = '$responsable_mante', 
            fecha_1erMant = '$fecha_1erMant', 
            estado = '$estado',
            fecha_2doMant = '$fecha_2doMant',
            estado2 = '$estado2',
            observaciones = '$observaciones'
        WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        echo "Registro actualizado exitosamente";
    } else {
        echo "Error actualizando el registro: " . $conn->error;
    }

    $conn->close();
} else {
    echo "No se recibieron datos correctamente.";
}

?>
