<?php
include __DIR__ . '/../Conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['edit_id'];
    $nombre = $_POST['Edit_nombrecomple'];
    $correo = $_POST['Edit_correoelect'];
    $correo1 = $_POST['Edit_primero'];
    $correo2 = $_POST['Edit_segundo'];
    $correo3 = $_POST['Edit_tercero'];
    $contrasena = $_POST['Edit_contrasena'];
    $observaciones = $_POST['Edit_observa'];

    // Verificar si se están recibiendo los datos
    echo "ID: $id, Nombre: $nombre, Correo: $correo, Correo1: $correo1, Correo2: $correo2, Correo3: $correo3, Contraseña: $contrasena, Observaciones: $observaciones";

    $sql = "UPDATE correocontra SET 
                 nombre = '$nombre', 
                 correo = '$correo', 
                 correo1 = '$correo1', 
                 correo2 = '$correo2',
                 correo3 = '$correo3',
                 contrasena = '$contrasena',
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
