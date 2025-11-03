<?php
// Incluir la conexión a la base de datos
include __DIR__ . '/../Conexion.php';

// Filtrar registros con estado "desarrollo"
$sql = "SELECT * FROM tickets WHERE estado = 'desarrollo'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table class='table table-striped'>";
    echo "<thead><tr><th>Estado</th><th>Usuario</th><th>Descripción</th><th>Área</th><th>Sucursal</th><th>Observaciones</th><th>Acciones</th></tr></thead><tbody>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row["estado"], ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . htmlspecialchars($row["user"], ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . htmlspecialchars($row["descripcion"], ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . htmlspecialchars($row["area"], ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . htmlspecialchars($row["sucursal"], ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>
                <textarea name='observacion' id='observacion_" . $row["id"] . "' class='form-control' placeholder='Escribe observación'>" . $row["observacion"] . "</textarea>
              </td>";
        echo "<td>
                <button class='btn btn-success resuelto-btn' data-id='" . $row["id"] . "'>Resuelto</button>
              </td>";
        echo "</tr>";
    }
    echo "</tbody></table>";
} else {
    echo "No hay resultados.";
}

$conn->close();
?>
