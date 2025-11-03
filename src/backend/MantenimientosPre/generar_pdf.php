<?php
require __DIR__ . '/../components/fpdf.php';
include __DIR__ . '/../Conexion.php';

// Reuse existing connection
$mysqli = $conn;

// Verificar conexión
if ($mysqli->connect_error) {
    die("Conexión fallida: " . $mysqli->connect_error);
}

// Consulta para obtener los datos
$query = "SELECT m.nombre_equipo, d.nombre, d.area, m.fecha_1erMant, m.fecha_2doMant 
          FROM mantenimientosprev m 
          JOIN directorio d ON m.responsable_equipo = d.nombre";
$result = $mysqli->query($query);

// Crear una instancia de FPDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 12);

// Agregar imagen (ajusta la ruta a la imagen y sus dimensiones)
$pdf->Image('../../img/logo.png', 10, 10, 30);  // Ruta de la imagen, X, Y, Ancho

// Título
$pdf->Cell(0, 10, utf8_decode('Registro de Mantenimientos Preventivos'), 0, 1, 'C');
$pdf->Ln(20);  // Espacio debajo del título

$pdf->SetFont('Arial', 'B', 8);  // Tamaño de letra más pequeño

// Anchura de las columnas
$w = array(28, 28, 28, 28, 20, 28, 20);

// Establecer color de relleno para las celdas del encabezado (color azul claro)
$pdf->SetFillColor(173, 216, 230);  // RGB para un azul claro

// Establecer el color del texto (opcional, si deseas que sea diferente)
$pdf->SetTextColor(0, 0, 0);  // Negro

// Establecer el grosor del borde (opcional, si deseas un borde más grueso)
$pdf->SetLineWidth(0.3);

// Encabezado de la tabla
$pdf->Cell($w[0], 6, utf8_decode('Nombre Equipo'), 1, 0, 'C', true);
$pdf->Cell($w[1], 6, utf8_decode('Nombre'), 1, 0, 'C', true);
$pdf->Cell($w[2], 6, utf8_decode('Área'), 1, 0, 'C', true);
$pdf->Cell($w[3], 6, utf8_decode('Fecha 1er Mant.'), 1, 0, 'C', true);
$pdf->Cell($w[4], 6, utf8_decode('Rúbrica'), 1, 0, 'C', true);
$pdf->Cell($w[5], 6, utf8_decode('Fecha 2do Mant.'), 1, 0, 'C', true);
$pdf->Cell($w[6], 6, utf8_decode('Rúbrica'), 1, 0, 'C', true);
$pdf->Ln();

// Datos de la tabla
$pdf->SetFont('Arial', '', 6);  // Tamaño de letra más pequeño para los datos

while ($row = $result->fetch_assoc()) {
    // Reducir nombre_equipo y eliminar el texto entre paréntesis o después de un espacio
    $nombre_equipo = explode(' ', trim($row['nombre_equipo']));
    $nombre_equipo_reducido = $nombre_equipo[0];

    $pdf->Cell($w[0], 6, utf8_decode($nombre_equipo_reducido), 1, 0, 'C');
    
    // Eliminar abreviaturas y reducir el nombre a las primeras dos palabras
    $nombre_parts = explode(' ', $row['nombre']);
    if (count($nombre_parts) > 1) {
        unset($nombre_parts[0]); // Elimina la primera palabra si es una abreviatura
    }
    $nombre_reducido = implode(' ', array_slice($nombre_parts, 0, 2)); // Limita a dos palabras
    
    // Celda centrada con el nombre reducido
    $pdf->Cell($w[1], 6, utf8_decode($nombre_reducido), 1, 0, 'C');

    $pdf->Cell($w[2], 6, utf8_decode($row['area']), 1, 0, 'C');

    // Solo mostrar fechas si no están vacías
    if (!empty($row['fecha_1erMant'])) {
        $pdf->Cell($w[3], 6, utf8_decode($row['fecha_1erMant']), 1, 0, 'C');
    } else {
        $pdf->Cell($w[3], 6, utf8_decode('-'), 1, 0, 'C'); // O colocar un guion si está vacío
    }

    $pdf->Cell($w[4], 6, utf8_decode(''), 1, 0, 'C');  // Rúbrica en blanco

    if (!empty($row['fecha_2doMant'])) {
        $pdf->Cell($w[5], 6, utf8_decode($row['fecha_2doMant']), 1, 0, 'C');
    } else {
        $pdf->Cell($w[5], 6, utf8_decode('-'), 1, 0, 'C'); // O colocar un guion si está vacío
    }

    $pdf->Cell($w[6], 6, utf8_decode(''), 1, 0, 'C');  // Rúbrica en blanco
    $pdf->Ln();
}

// Salida del PDF
$pdf->Output();

$mysqli->close();
?>
