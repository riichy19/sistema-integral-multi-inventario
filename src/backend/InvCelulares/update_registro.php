<?php
include __DIR__ . '/../Conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['Edit_id'];
    $responsable = $_POST['Edit_responsable'];
    $sucursal = $_POST['Edit_sucursal'];
    $modelo = $_POST['Edit_modelo'];
    $Numtel = $_POST['Edit_numerotel'];
    $imei = $_POST['Edit_imei'];
    $ns = $_POST['Edit_numeroSerie'];
    $plan = $_POST['Edit_planDatos'];
    $descripcionPlan = $_POST['Edit_descripcion'];

    // Verificar si se están recibiendo los datos
    echo "ID: $id, Responsable: $responsable, Sucursal: $sucursal, Modelo: $modelo, Numtel: $Numtel, IMEI: $imei, NS: $ns, Plan: $plan, Descripción: $descripcionPlan";

    $sql = "UPDATE celulares SET 
                 responsable = '$responsable', 
                 sucursal = '$sucursal', 
                 modelo = '$modelo', 
                 Numtel = '$Numtel',
                 imei = '$imei',
                 ns = '$ns',
                 plan = '$plan',
                 descripcionPlan = '$descripcionPlan'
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
