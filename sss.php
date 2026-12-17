<?php
require('pdf/fpdf.php');
$pdf = new FPDF();
$pdf->AddPage();
$pdf->Image('logout.png', 20, 12, 180);
$pdf->SetFont('Arial', 'B', 10);
$pdf->Ln(30);

include("base_conn.php");

$carrera = $_GET['programa_educativo_id'] ?? '';
$materia = $_GET['id_materia'] ?? '';
$buscar_nom = $_GET['buscar_nom'] ?? '';
$id_maestro = $_GET['id_maestro'] ?? '';

// Modifica la consulta SQL para incluir los filtros
$sql = "SELECT nombre, fecha, promedio_total 
        FROM autoevaluacion 
        WHERE programa_educativo_id LIKE '%$carrera%' 
        AND id_materia LIKE '%$materia%' 
        AND nombre LIKE '%$buscar_nom%' 
        AND id_maestro LIKE '%$id_maestro%'";

$result = $conn->query($sql);

$pdf->Cell(70, 10, 'Autoevaluaciones UTO', 0, 2, 'C');
$pdf->Cell(70, 10, 'Nombre del Alumno', 1, 0, 'C');
$pdf->Cell(70, 10, 'Fecha de Envio', 1, 0, 'C');
$pdf->Cell(50, 10, 'Promedio', 1, 1, 'C');

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(70, 10, $row["nombre"], 1, 0, 'C');
        $pdf->Cell(70, 10, $row["fecha"], 1, 0, 'C');
        $pdf->Cell(50, 10, $row["promedio_total"], 1, 1, 'C');
    }
} else {
    $pdf->Cell(190, 10, 'No se encontraron evaluaciones', 1, 1, 'C');
}

$pdf->Output('D', 'autoevaluaciones.pdf');

$conn->close();
?>
