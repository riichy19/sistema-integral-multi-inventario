<?php
// backend/Directorio/InsertarTicket.php

// Verificar si el formulario fue enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Incluir el archivo de conexión a la base de datos
    include __DIR__ . '/../../src/backend/Conexion.php'; // Asegúrate de ajustar la ruta si es necesario

    // Recoger los datos del formulario utilizando la función mysqli_real_escape_string para evitar inyecciones SQL
    $estado = mysqli_real_escape_string($conn, $_POST['estado']);
    $user = mysqli_real_escape_string($conn, $_POST['user']);
    $descripcion = mysqli_real_escape_string($conn, $_POST['descripcion']);
    $area = mysqli_real_escape_string($conn, $_POST['area']);
    $sucursal = mysqli_real_escape_string($conn, $_POST['sucursal']);
    $observacion = isset($_POST['observacion']) ? mysqli_real_escape_string($conn, $_POST['observacion']) : '';

    // Crear la consulta SQL para insertar los datos
    $query = "INSERT INTO tickets (estado, user, descripcion, area, sucursal, observacion) 
              VALUES ('$estado', '$user', '$descripcion', '$area', '$sucursal', '$observacion')";

    // Ejecutar la consulta y verificar si la inserción fue exitosa
    if (mysqli_query($conn, $query)) {
        echo "Registro insertado exitosamente";
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($conn);
    }

    // Cerrar la conexión a la base de datos
    mysqli_close($conn);
}
?>
