<?php
// Incluir la conexión a la base de datos
include __DIR__ . '/../../src/backend/Conexion.php';

// Filtrar registros con estado "desarrollo"
$sql = "SELECT * FROM tickets WHERE estado = 'desarrollo'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table class='table table-striped'>";
    echo "<thead><tr><th>Estado</th><th>Usuario</th><th>Descripción</th><th>Área</th><th>Sucursal</th><th>Observaciones</th></tr></thead><tbody>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row["estado"] . "</td>";
        echo "<td>" . $row["user"] . "</td>";
        echo "<td>" . $row["descripcion"] . "</td>";
        echo "<td>" . $row["area"] . "</td>";
        echo "<td>" . $row["sucursal"] . "</td>";
        echo "<td>" . $row["observacion"] . "</td>";
        echo "<td>
              </td>";
        echo "</tr>";
    }
    echo "</tbody></table>";
} else {
    echo "No hay resultados.";
}

$conn->close();
?>
