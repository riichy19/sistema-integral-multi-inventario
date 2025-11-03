<?php
// Incluir la conexión a la base de datos
include __DIR__ . '/../Conexion.php';

// Configuración para la paginación
$registrosPorPagina = 6;  // Mostrar 10 registros por página
$paginaActual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;  // Página actual
$offset = ($paginaActual - 1) * $registrosPorPagina;  // Calcular el offset

// Consultar el total de registros para la paginación
$sqlTotal = "SELECT COUNT(*) as total FROM equiposcomputo";
$resultTotal = $conn->query($sqlTotal);
$totalRegistros = $resultTotal->fetch_assoc()['total'];
$totalPaginas = ceil($totalRegistros / $registrosPorPagina);  // Calcular el total de páginas

// Consultar los registros limitados por página
$sql = "SELECT * FROM equiposcomputo ORDER BY id DESC LIMIT $offset, $registrosPorPagina";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>" . htmlspecialchars($row["id"]) . "</td>
            <td>" . htmlspecialchars($row["nom_equipo"]) . "</td>
            <td>" . htmlspecialchars($row["nom_responsable"]) . "</td>
            <td>" . htmlspecialchars($row["uso"]) . "</td>
            <td>" . htmlspecialchars($row["ubicacion"]) . "</td>
            <td>" . htmlspecialchars($row["area"]) . "</td>
            <td>" . htmlspecialchars($row["marca"]) . "</td>
            <td>" . htmlspecialchars($row["tipo"]) . "</td>
            <td>" . htmlspecialchars($row["modelo_cpu"]) . "</td>
            <td>" . htmlspecialchars($row["num_serie_cpu"]) . "</td>
            <td>" . htmlspecialchars($row["modelo_monitor"]) . "</td>
            <td>" . htmlspecialchars($row["ip"]) . "</td>
            <td>" . htmlspecialchars($row["tipo_ip"]) . "</td>
            <td>" . htmlspecialchars($row["observaciones"]) . "</td>
            <td>" . htmlspecialchars($row["restauracion_disc"]) . "</td>
            <td>" . htmlspecialchars($row["dominio_uniparts"]) . "</td>
            <td>" . htmlspecialchars($row["teclado"]) . "</td>
            <td>" . htmlspecialchars($row["mouse"]) . "</td>
            <td>" . htmlspecialchars($row["asegurado"]) . "</td>
            <td>" . htmlspecialchars($row["fecha_asegurado"]) . "</td>
            <td>" . htmlspecialchars($row["monto_asegurado"]) . "</td>
            <td>" . htmlspecialchars($row["SisOpe"]) . "</td>
            <td>" . htmlspecialchars($row["ram"]) . "</td>
            <td>" . htmlspecialchars($row["discduro"]) . "</td>
            <td>" . htmlspecialchars($row["procesador"]) . "</td>
            <td>" . htmlspecialchars($row["NumSerieMonitor"]) . "</td>
            <td>" . htmlspecialchars($row["officeVersion"]) . "</td>
            <td>" . htmlspecialchars($row["cambioBateria"]) . "</td>
            <td>" . htmlspecialchars($row["modeloNB"]) . "</td>
            <td>" . htmlspecialchars($row["numSerieNB"]) . "</td>
            <td><button class='btn btn-secondary btn-sm editar-button'>Editar</button></td>
            <td><button class='btn btn-danger btn-sm eliminar-button' data-id='" . htmlspecialchars($row["id"]) . "'>Eliminar</button></td>
            <td><a href='../src/backend/InvEquiposCompu/generar_pdf.php?id=" . htmlspecialchars($row["id"]) . "' target='_blank'><img src=img/pdf.png width=47px height=47px></a></td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='30'>No se encontraron registros</td></tr>";
}

$conn->close();
?>
