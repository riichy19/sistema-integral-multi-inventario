<?php
include __DIR__ . '/../Conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['Edit_id'];
    $nombre = $_POST['Edit_nombre'];
    $usuario = $_POST['Edit_Usuario'];
    $contrasena = $_POST['Edit_contra'];
    $nivel = $_POST['Edit_nivel'];

    // Verificar si se están recibiendo los datos
    echo "ID: $id, nombre: $nombre, usuario: $usuario, contrasena: $contrasena, nivel: $nivel";

    $sql = "UPDATE empleados SET 
            nombre = '$nombre',
            usuario = '$usuario', 
            contrasena = '$contrasena', 
            nivel = '$nivel'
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
