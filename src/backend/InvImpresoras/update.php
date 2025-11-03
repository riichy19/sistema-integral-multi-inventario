<?php
include __DIR__ . '/../Conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['Edit_id'];
    $marca = $_POST['Edit_marca'];
    $modelo = $_POST['Edit_modelo'];
    $numSerie = $_POST['Edit_Nuserie'];
    $uso = $_POST['Edit_enUso'];
    $tipo = $_POST['Edit_tipo'];
    $sucursal = $_POST['Edit_sucursal'];
    $area = $_POST['Edit_area'];

    // Verificar si se están recibiendo los datos
    echo "ID: $id, marca: $marca, modelo: $modelo, numSerie: $numSerie, uso: $uso, tipo: $tipo, sucursal: $sucursal, area: $area";

    $sql = "UPDATE impresoras SET 
                 marca = '$marca', 
                 modelo = '$modelo', 
                 numSerie = '$numSerie', 
                 uso = '$uso',
                 tipo = '$tipo',
                 sucursal = '$sucursal',
                 area = '$area'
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
