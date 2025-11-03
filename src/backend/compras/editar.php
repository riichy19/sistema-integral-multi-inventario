<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include __DIR__ . '/../Conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recoger los datos del formulario
    $id = $_POST['edit_id'];
    $fecha = $_POST['fecha'];
    $articulo = $_POST['articu'];
    $articulos_comprados = $_POST['articuComprados'];
    $proveedor1 = $_POST['proveeuno'];
    $precio1 = $_POST['preciouno'];
    $precio_total = $_POST['precio_total'];

    $proveedor2 = $_POST['proveedos'];
    $precio2 = $_POST['preciodos'];
    $proveedor3 = $_POST['proveetres'];
    $precio3 = $_POST['preciotres'];
    
    $tipo_de_producto = $_POST['tipoProducto'];
    $empresa = $_POST['empres'];
    $area = $_POST['area'];
    $usuario = $_POST['usuari'];
    $observaciones = $_POST['observa'];

    // Verificar si se están recibiendo los datos
    echo "ID: $id, Fecha: $fecha, Articulo: $articulo, Articulos Comprados: $articulos_comprados, Proveedor 1: $proveedor1, Precio 1: $precio1, precio total: $precio_total,, Proveedor 2: $proveedor2, Precio 2: $precio2, Proveedor 3: $proveedor3, Precio 3: $precio3, Tipo de Producto: $tipo_de_producto, Empresa: $empresa, Area: $area, Usuario: $usuario, Observaciones: $observaciones";

    // Consulta SQL para actualizar el registro
    $sql = "UPDATE compras SET 
            fecha = '$fecha',
            articulo = '$articulo',
            articulos_comprados = '$articulos_comprados',
            proveedor1 = '$proveedor1',
            precio1 = '$precio1',
            precio_total = '$precio_total',
            proveedor2 = '$proveedor2',
            precio2 = '$precio2',
            proveedor3 = '$proveedor3',
            precio3 = '$precio3',
            tipo_de_producto = '$tipo_de_producto',
            empresa = '$empresa',
            area = '$area',
            usuario = '$usuario',
            observaciones = '$observaciones'
        WHERE id = $id";

    // Imprimir la consulta para verificarla
    echo $sql;

    // Ejecutar la consulta y verificar si fue exitosa
    if ($conn->query($sql) === TRUE) {
        echo "Registro actualizado exitosamente";
    } else {
        echo "Error actualizando el registro: " . $conn->error;
    }

    // Cerrar la conexión
    $conn->close();
} else {
    echo "No se recibieron datos correctamente.";
}
?>
