<?php
include __DIR__ . '/../Conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recoger los datos del formulario
    $id = $_POST['id'];
    $nom_equipo = $_POST['nombreEquipo'];
    $nom_responsable = $_POST['responsable'];
    $uso = $_POST['enUso'];
    $ubicacion = $_POST['ubicacion'];
    $area = $_POST['area'];
    $marca = $_POST['marca'];
    $tipo = $_POST['tipo'];
    $modelo_cpu = $_POST['modeCPU'];
    $num_serie_cpu = $_POST['serie'];
    $modelo_monitor = $_POST['modeloMonitor'];
    $ip = $_POST['ip'];
    $tipo_ip = $_POST['tipoIP'];
    $observaciones = $_POST['observaciones'];
    $restauracion_disc = $_POST['restauracion'];
    $dominio_uniparts = $_POST['dominio'];
    $teclado = $_POST['teclado'];
    $mouse = $_POST['mouse'];
    $asegurado = $_POST['asegurado'];
    $fecha_asegurado = $_POST['fecha_segurado'];
    $monto_asegurado = $_POST['monAsegura'];
    $SisOpe = $_POST['SistOperativo'];
    $ram = $_POST['ram'];
    $discduro = $_POST['disDuro'];
    $procesador = $_POST['procesador'];
    $NumSerieMonitor = $_POST['seMonitor'];
    $officeVersion = $_POST['officeV'];
    $EnFuncionNB = $_POST['moNB'];
    $cambioBateria = $_POST['camBateria'];
    $modeloNB = $_POST['moNB'];
    $numSerieNB = $_POST['numSeNB'];

    // Preparar y ejecutar la consulta SQL
    $sql = "INSERT INTO equiposcomputo (id, nom_equipo, nom_responsable, uso, ubicacion, area, marca, tipo, modelo_cpu, num_serie_cpu, modelo_monitor, ip, tipo_ip, observaciones, restauracion_disc, dominio_uniparts, teclado, mouse, asegurado, fecha_asegurado, monto_asegurado, SisOpe, ram, discduro, procesador, NumSerieMonitor, officeVersion, EnFuncionNB, cambioBateria, modeloNB, numSerieNB) 
            VALUES ('$id', '$nom_equipo', '$nom_responsable', '$uso', '$ubicacion', '$area', '$marca', '$tipo', '$modelo_cpu', '$num_serie_cpu', '$modelo_monitor', '$ip', '$tipo_ip', '$observaciones', '$restauracion_disc', '$dominio_uniparts', '$teclado', '$mouse', '$asegurado', '$fecha_asegurado', '$monto_asegurado', '$SisOpe', '$ram', '$discduro', '$procesador', '$NumSerieMonitor', '$officeVersion', '$EnFuncionNB', '$cambioBateria', '$modeloNB', '$numSerieNB')";

    if ($conn->query($sql) === TRUE) {
        echo "Nuevo registro creado exitosamente";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // Cerrar la conexión
    $conn->close();
}
?>
