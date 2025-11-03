<?php

// Incluir la conexión a la base de datos
include __DIR__ . '/../Conexion.php';

// Consultar todos los datos inicialmente
$sql = "SELECT * FROM historialequiposcomp";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>" . $row["id"] . "</td>
            <td>" . $row["resp_movimiento"] . "</td>
            <td>" . $row["fechaEvento"] . "</td>
            <td>" . $row["motivoRazon"] . "</td>
            <td>" . $row["idanterior"] . "</td>
            <td>" . $row["nom_equipo"] . "</td>
            <td>" . $row["nom_responsable"] . "</td>
            <td>" . $row["uso"] . "</td>
            <td>" . $row["ubicacion"] . "</td>
            <td>" . $row["area"] . "</td>
            <td>" . $row["marca"] . "</td>
            <td>" . $row["tipo"] . "</td>
            <td>" . $row["modelo_cpu"] . "</td>
            <td>" . $row["num_serie_cpu"] . "</td>
            <td>" . $row["modelo_monitor"] . "</td>
            <td>" . $row["ip"] . "</td>
            <td>" . $row["tipo_ip"] . "</td>
            <td>" . $row["observaciones"] . "</td>
            <td>" . $row["restauracion_disc"] . "</td>
            <td>" . $row["dominio_uniparts"] . "</td>
            <td>" . $row["teclado"] . "</td>
            <td>" . $row["mouse"] . "</td>
            <td>" . $row["asegurado"] . "</td>
            <td>" . $row["fecha_asegurado"] . "</td>
            <td>" . $row["monto_asegurado"] . "</td>
            <td>" . $row["SisOpe"] . "</td>
            <td>" . $row["ram"] . "</td>
            <td>" . $row["discduro"] . "</td>
            <td>" . $row["procesador"] . "</td>
            <td>" . $row["NumSerieMonitor"] . "</td>
            <td>" . $row["officeVersion"] . "</td>
            <td>" . $row["EnFuncionNB"] . "</td>
            <td>" . $row["cambioBateria"] . "</td>
            <td>" . $row["modeloNB"] . "</td>
            <td>" . $row["numSerieNB"] . "</td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='35'>No se encontraron registros</td></tr>";
}
$conn->close();

?>
