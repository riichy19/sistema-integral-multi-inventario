<?php
include __DIR__ . '/../Conexion.php';
$id = isset($_POST['id-edit']) ? (int)$_POST['id-edit'] : 0;

if ($id > 0) {
    $fecha = $_POST['fecha-edit'];
    $modelo = $_POST['modelo-edit'];
    $lecturaAntes = (int)$_POST['lectAnte-edit'];
    $lecturaActual = (int)$_POST['LectuActual-edit'];
    $diferencia = (int)$_POST['dif-edit'];
    $personalLectura = $_POST['PersoLectura-edit'];
    $actividad = $_POST['activi-edit'];
    $observaciones = $_POST['observa-edit'];

    $sql = "UPDATE ricohs SET 
                 fecha = '$fecha', 
                 modelo = '$modelo', 
                 lecturaAntes = $lecturaAntes, 
                 lecturaActual = $lecturaActual,
                 diferencia = $diferencia,
                 personalLectura = '$personalLectura',
                 actividad = '$actividad',
                 observaciones = '$observaciones'
             WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        echo "Registro actualizado exitosamente";
    } else {
        echo "Error actualizando el registro: " . $conn->error;
    }
} else {
    echo "ID inválido, no se puede actualizar el registro.";
}

$conn->close();

?>
