<?php
include __DIR__ . '/../Conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recoger los datos del formulario
    $fecha = $_POST['fecha'];
    $articulo = $_POST['articu'];
    $articulos_comprados = $_POST['articuComprados'];
    $proveedor1 = $_POST['proveeuno'];
    $precio1 = $_POST['preciouno'];
    $proveedor2 = $_POST['proveedos'];
    $precio2 = $_POST['preciodos'];
    $proveedor3 = $_POST['proveetres'];
    $precio3 = $_POST['preciotres'];
    $precio_total = $_POST['precioTotal'];  // Recibiendo el precio total desde el formulario
    $tipo_de_producto = $_POST['tipoProducto'];
    $empresa = $_POST['empres'];
    $area = $_POST['area'];
    $usuario = $_POST['usuari'];
    $observaciones = $_POST['observa'];

    // Preparar la consulta para insertar un nuevo registro en la tabla 'compras'
    $stmt = $conn->prepare("INSERT INTO compras (fecha, articulo, articulos_comprados, proveedor1, precio1, proveedor2, precio2, proveedor3, precio3, precio_total, tipo_de_producto, empresa, area, usuario, observaciones) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    // Enlazar parámetros y ejecutar la consulta
    $stmt->bind_param("ssisdsdsdssssss", $fecha, $articulo, $articulos_comprados, $proveedor1, $precio1, $proveedor2, $precio2, $proveedor3, $precio3, $precio_total, $tipo_de_producto, $empresa, $area, $usuario, $observaciones);

    if ($stmt->execute()) {
        echo "Nuevo registro creado exitosamente";
    } else {
        echo "Error en la ejecución de la consulta: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
