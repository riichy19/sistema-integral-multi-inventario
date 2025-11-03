<?php
session_start();
include __DIR__ . '/../Conexion.php';

// Inicializar la variable de intentos fallidos si no existe
if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
}

$usuario = $_POST['email'];
$contrasena = $_POST['password'];

// Verificar si el número de intentos excede el límite
if ($_SESSION['login_attempts'] >= 10) {
    header("Location: ../../login.html?error=2"); // Demasiados intentos fallidos
    exit();
}

$query = "SELECT * FROM empleados WHERE usuario = ? AND contrasena = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ss", $usuario, $contrasena);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Usuario autenticado correctamente
    $row = $result->fetch_assoc();
    $_SESSION['nombre'] = $row['nombre'];
    $_SESSION['login_attempts'] = 0; // Reiniciar los intentos fallidos
    header("Location: ../../Directorio.php");
    exit();
} else {
    // Credenciales incorrectas
    $_SESSION['login_attempts']++;
    header("Location: ../../login.html?error=1&attempts=" . $_SESSION['login_attempts']); // Credenciales incorrectas
    exit();
}

$stmt->close();
$conn->close();
?>
