<?php
header('Content-Type: application/json');

// Decodifica el JSON recibido
$data = json_decode(file_get_contents("php://input"), true);

// Verifica si la contraseña ingresada es "admin"
if ($data['password'] === 'admin') {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}
?>
