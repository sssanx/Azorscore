<?php
require('pdf/fpdf.php');//incluir la biblioteca FPDF , podemos crear y manipular el pdf
// es una clase de PHP que permite generar archivos PDF utilizando solo PHP

$pdf = new FPDF();//creamos una instancia=podemos utilizar los metodos de la libreria FPDF como crear, agregar celdas
$pdf->AddPage();//agrega una nueva pagina del pdf , podemos utilizar muchas veces $pdf por que es como un contenedor
$pdf->Image('logout.png', 20, 12, 180);// Agregar el logo en la posición 1(x)h-, 2(y)v/ con un ancho de (3)33 mm 
$pdf->SetFont('Arial', 'B', 10);// establece la fuente que se utiliza para el texto del PDF.
$pdf->Ln(30);//Salto de línea para separar el encabezado de la tabla

include("base_conn.php");

$carrera = $_GET['programa_educativo_id'] ?? '';
$materia = $_GET['id_materia'] ?? '';


$sql = "SELECT nombre, fecha, promedio_total FROM autoevaluacion WHERE programa_educativo_id LIKE '%$carrera%' 
        AND id_materia LIKE '%$materia%'"; 
//
$result = $conn->query($sql);

$pdf->Cell(70,10, 'Autoevaluaciones UTO', 0,2,'C');
// Encabezados de la tabla
$pdf->Cell(70, 10, 'Nombre del Alumno', 1, 0, 'C');//el cell es un método de la clase FPDF
// para agregar una celda al documento PDF.,70 de ancho y de alto 10cm
$pdf->Cell(70, 10, 'Fecha de Envio', 1, 0, 'C');// c =alinea el txt o como que lo centra en las celdas
//1 = el borde alrededor de la celda., en 0= es un salto de linea
$pdf->Cell(50, 10, 'Promedio', 1, 1, 'C');

// Datos de la tabla
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {// aqui el array va acceder con un clave-valor , va a interactuar con 
        //la base de datos y podra arrojar el valor en este nombre = pol , aqui la clave por ejem. nombre y el valor 
        //que esta en la base valor=pol y eso lo va a imprimir en una celda.
        $pdf->SetFont('Arial', '', 10);//aqui es la fuente del texto y tamaño
        $pdf->Cell(70, 10, $row["nombre"], 1, 0, 'C');
        $pdf->Cell(70, 10, $row["fecha"], 1, 0, 'C');
        $pdf->Cell(50, 10, $row["promedio_total"], 1, 1, 'C');
    }
} else {
    $pdf->Cell(190, 10, 'No se encontraron evaluaciones', 1, 1, 'C');
}

// Salida del PDF
$pdf->Output('D', 'autoevaluaciones.pdf');

$conn->close();
?>