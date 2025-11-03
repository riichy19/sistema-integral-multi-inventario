<?php
// Incluir la conexión a la base de datos
include __DIR__ . '/../Conexion.php';

// Obtener los parámetros de filtro enviados desde JavaScript
$filterType = isset($_POST['filterType']) ? $_POST['filterType'] : '';
$filterValue = isset($_POST['filterValue']) ? $_POST['filterValue'] : '';

// Construir la consulta SQL
$sql = "SELECT * FROM equiposcomputo";

if (!empty($filterType) && !empty($filterValue)) {
    // Evitar inyección SQL usando declaraciones preparadas
    $sql .= " WHERE " . $filterType . " LIKE ?";
}

// Preparar la declaración SQL
$stmt = $conn->prepare($sql);

if (!empty($filterType) && !empty($filterValue)) {
    $likeValue = "%" . $filterValue . "%";
    $stmt->bind_param("s", $likeValue);
}

// Ejecutar la declaración
$stmt->execute();
$result = $stmt->get_result();

// Mostrar los resultados en la tabla
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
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
            
            <td><button class='small-button editar-button'>Editar</button></td>
            
            <td><button class='btn btn-danger eliminar-button' data-id='" . htmlspecialchars($row["id"]) . "'>Eliminar</button></td>
            <td><a href='../src/backend/InvEquiposCompu/generar_pdf.php?id=" . htmlspecialchars($row["id"]) . "' class='btn btn-success' target='_blank'>PDF</a></td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='30'>No se encontraron registros</td></tr>";
}

$stmt->close();
$conn->close();
?>
