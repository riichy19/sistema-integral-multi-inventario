<?php
// Incluir la conexión a la base de datos
include __DIR__ . '/../Conexion.php';

// Verificar si se ha pasado un ID por la URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Recibir los valores del formulario
    $nom_equipo = $_POST['editarnombreEquipo'];
    $nom_responsable = $_POST['editarresponsable'];
    $uso = $_POST['editarenUso'];
    $ubicacion = $_POST['editar_ubicacion'];
    $area = $_POST['editar_area'];
    $marca = $_POST['editar_marca'];
    $tipo = $_POST['editar_tipo'];
    $modelo_cpu = $_POST['editar_modeCPU'];
    $num_serie_cpu = $_POST['editar_serie'];
    $modelo_monitor = $_POST['editar_modeloMonitor'];
    $ip = $_POST['editar_ip'];
    $tipo_ip = $_POST['editar_tipoIP'];
    $observaciones = $_POST['editar_observaciones'];
    $restauracion_disc = $_POST['editar_restauracion'];
    $dominio_uniparts = $_POST['editar_dominio'];
    $teclado = $_POST['editar_teclado'];
    $mouse = $_POST['editar_mouse'];
    $asegurado = $_POST['editar_asegurado'];
    $fecha_asegurado = $_POST['editar_fecha_segurado'];
    $monto_asegurado = $_POST['editar_monAsegura'];
    $SisOpe = $_POST['editar_SistOperativo'];
    $ram = $_POST['editar_ram'];
    $discduro = $_POST['editar_disDuro'];
    $procesador = $_POST['editar_procesador'];
    $NumSerieMonitor = $_POST['editar_seMonitor'];
    $officeVersion = $_POST['editar_officeV'];
    $cambioBateria = $_POST['editar_camBateria'];
    $modeloNB = $_POST['editar_moNB'];
    $numSerieNB = $_POST['editar_numSeNB'];

    // Actualizar los valores en la base de datos
    $sql = "UPDATE equiposcomputo SET 
                nom_equipo = '$nom_equipo', 
                nom_responsable = '$nom_responsable', 
                uso = '$uso', 
                ubicacion = '$ubicacion',
                area = '$area',
                marca = '$marca',
                tipo = '$tipo',
                modelo_cpu = '$modelo_cpu',
                num_serie_cpu = '$num_serie_cpu',
                modelo_monitor = '$modelo_monitor',
                ip = '$ip',
                tipo_ip = '$tipo_ip',
                observaciones = '$observaciones',
                restauracion_disc = '$restauracion_disc',
                dominio_uniparts = '$dominio_uniparts',
                teclado = '$teclado',
                mouse = '$mouse',
                asegurado = '$asegurado',
                fecha_asegurado = '$fecha_asegurado',
                monto_asegurado = '$monto_asegurado',
                SisOpe = '$SisOpe',
                ram = '$ram',
                discduro = '$discduro',
                procesador = '$procesador',
                NumSerieMonitor = '$NumSerieMonitor',
                officeVersion = '$officeVersion',
                cambioBateria = '$cambioBateria',
                modeloNB = '$modeloNB',
                numSerieNB = '$numSerieNB'
            WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        echo "Registro actualizado exitosamente";
    } else {
        echo "Error actualizando el registro: " . $conn->error;
    }


} else {
    echo "ID no proporcionado";
}

$conn->close();
?>
