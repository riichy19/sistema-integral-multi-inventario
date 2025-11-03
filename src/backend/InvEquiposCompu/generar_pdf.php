<?php
require __DIR__ . '/../components/fpdf.php';
include __DIR__ . '/../Conexion.php';

// Obtener el ID del equipo a generar PDF
$id = $_GET['id'];

// Consultar los datos del equipo usando el ID
$sql = "SELECT nom_responsable, ubicacion, nom_equipo, tipo, marca, area, SisOpe, num_serie_cpu, modelo_cpu, ram, discduro, procesador 
        FROM equiposcomputo WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    // Crear una instancia de FPDF
    $pdf = new FPDF();
    $pdf->AddPage();

    // Establecer la fuente a Arial, tamaño 11
    $pdf->SetFont('Arial', '', 11);

    // Agregar el logo (ajusta la ruta y tamaño según sea necesario)
    $logo = '../../img/logo.png'; // Ruta al logo
    $pdf->Image($logo, 8, 8, 41); // X, Y, Ancho

    // Título central
    $pdf->SetY(15);
    $pdf->SetX(0);
    $pdf->SetFont('Arial', 'B', 19);
    $pdf->Cell(0, 29, utf8_decode('Asignación de equipos Uniparts'), 0, 1, 'C');

    // Cambiar tamaño de fuente a Arial 13 para el texto
    $pdf->SetFont('Arial', '', 13);

    // Mostrar los datos del equipo
    $pdf->Cell(0, 10, utf8_decode('Nombre del responsable: ' . htmlspecialchars($row['nom_responsable'])), 0, 1, 'L');
    $pdf->Cell(0, 10, utf8_decode('Ubicación: ' . htmlspecialchars($row['ubicacion'])), 0, 1, 'L');
    $pdf->Cell(0, 10, utf8_decode('Nombre del Equipo: ' . htmlspecialchars($row['nom_equipo']) . '    Tipo: ' . htmlspecialchars($row['tipo'])), 0, 1, 'L');
    $pdf->Cell(0, 10, utf8_decode('Marca: ' . htmlspecialchars($row['marca'])), 0, 1, 'L');
    $pdf->Cell(0, 10, utf8_decode('Área: ' . htmlspecialchars($row['area'])), 0, 1, 'L');

    // Especificaciones del equipo
    $pdf->SetFont('Arial', 'B', 13);
    $pdf->Cell(0, 10, utf8_decode('Especificaciones del equipo'), 1, 1, 'C');
    
    // Cambiar tamaño de fuente a Arial 13 para el texto
    $pdf->SetFont('Arial', '', 10);

    $pdf->Cell(0, 10, utf8_decode('-Sistema Operativo: ' . htmlspecialchars($row['SisOpe']) .'   -Serie CPU: ' . htmlspecialchars($row['num_serie_cpu'])), 0, 1, 'C');
    $pdf->Cell(0, 10, utf8_decode('-Modelo CPU: ' . htmlspecialchars($row['modelo_cpu']) . '   -Memoria RAM: ' . htmlspecialchars($row['ram'])), 0, 1, 'C');
    $pdf->Cell(0, 10, utf8_decode('-Disco Duro: ' . htmlspecialchars($row['discduro']) .'   -Procesador: ' . htmlspecialchars($row['procesador'])), 0, 1, 'C');

    // Agregar un comunicado
    $pdf->Ln(5); // Espacio reducido antes del comunicado
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->SetFont('Arial', '', 12);
    $pdf->MultiCell(0, 6, utf8_decode("El equipo de cómputo que es asignado al colaborador es propiedad de Uniparts S.A de C.V. Se entrega en virtud de herramienta de trabajo y como tal el colaborador se compromete a darle un uso apropiado y acorde a sus actividades. El mismo solamente debe ser utilizado para el servicio de Uniparts S.A de C.V. Deberá ser tratado de la mejor manera posible."));
    $pdf->MultiCell(0, 6, utf8_decode("Con la firma de esta forma, el colaborador acepta y se compromete a:"));

    // Agregar una lista de 5 puntos
    $pdf->Ln(5); // Espacio reducido antes de la lista
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->SetFont('Arial', '', 12);
    $pdf->MultiCell(0, 6, utf8_decode("- Reportar oportunamente fallas en el equipo\n- Estar al tanto de los mantenimientos preventivos que se tengan programados para el equipo\n- Reportar en caso de robo, el suceso con el acta del ministerio público\n- En caso de extravío o mal trato por descuido o mal uso por parte del usuario, la reposición del equipo o la reparación estará a cargo del colaborador\n- El equipo será devuelto a requerimiento de Uniparts S.A de C.V. En el momento que se solicite, en caso contrario su costo será absorbido por el colaborador."));

    // Agregar más comunicado
    $pdf->Ln(5); // Espacio reducido antes del comunicado final
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->SetFont('Arial', '', 12);
    $pdf->MultiCell(0, 6, utf8_decode("He leído y entiendo lo arriba escrito, acepto la responsabilidad que esto implica. El mal uso del equipo de cómputo será responsabilidad mía y cualquier anomalía al respecto la reportaré inmediatamente para que el personal autorizado enmiende cualquier desperfecto y la empresa determine la sanción correspondiente."));

    $pdf->Ln(5); // Espacio reducido antes del comunicado final
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->SetFont('Arial', '', 11);
    $pdf->MultiCell(0, 5, utf8_decode("Nota: En caso de que el equipo sea compartido por más de un responsable, todos deberán firmar de conformidad aceptando las políticas mencionadas con anterioridad."));

    $pdf->Ln(5); // Espacio reducido antes del comunicado final
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->SetFont('Arial', '', 11);
    $pdf->Cell(0, 10, utf8_decode('__________________'), 0, 1, 'C');

    // Guardar y enviar el PDF
    $pdf->Output('D', 'Asignacion_Equipo_' . $id . '.pdf'); // 'D' para descargar directamente

} else {
    echo utf8_decode("No se encontraron datos para el equipo con ID: " . htmlspecialchars($id));
}

$conn->close();
?>
