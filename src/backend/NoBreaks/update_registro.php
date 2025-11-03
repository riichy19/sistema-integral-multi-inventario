<?php
include __DIR__ . '/../Conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['Edit_id'];
    $Funciona = $_POST['Edit_enfuncion'];
    $Modelo = $_POST['Edit_modelo'];
    $NumSerie = $_POST['Edit_nuSerie'];
    $area = $_POST['Edit_area'];
    $sucursal = $_POST['Edit_sucursal'];
    $fechaBaterias = $_POST['Edit_cambiBateria'];

    // Verificar si se están recibiendo los datos
    echo "ID: $id, Funciona: $Funciona, Modelo: $Modelo, NumSerie: $NumSerie, area: $area, sucursal: $sucursal, fechaBaterias: $fechaBaterias";

    $sql = "UPDATE nobreaks SET 
            Funciona = '$Funciona',
            Modelo = '$Modelo', 
            NumSerie = '$NumSerie', 
            area = '$area', 
            sucursal = '$sucursal',
            fechaBaterias = '$fechaBaterias'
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
