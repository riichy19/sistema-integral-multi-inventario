<?php
include __DIR__ . '/../Conexion.php';

$sql = "SELECT * FROM empleados";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>" . $row["id"] . "</td>
            <td>" . $row["nombre"] . "</td>
            <td>" . $row["usuario"] . "</td>
            <td>" . $row["contrasena"] . "</td>
            <td>" . $row["nivel"] . "</td>
            <td>
            <td><button class='small-button editar-button'>Editar</button></td>
            <td><button class='btn btn-danger eliminar-button' data-id='" . htmlspecialchars($row["id"]) . "'>Eliminar</button></td>
            </td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='6'>No se encontraron registros</td></tr>";
}
$conn->close();
?>
