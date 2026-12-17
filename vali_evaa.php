<?php
include("base_conn.php");


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $programa_educativo_id = $_POST['programa_educativo_id'];
    $matricula = $_POST['matricula'];
    $acuerdos = $_POST['acuerdos'];
    $comunicacion = $_POST['comunicacion'];
    $respeto = $_POST['respeto'];
    $trabajo = $_POST['trabajo'];
    $id_materia=$_POST['id_materia'];
    //$id_maestro=$_POST['id_maestro'];
    
    // Calcular el promedio total
    $promedio_total = ($acuerdos + $comunicacion + $respeto + $trabajo) / 4;

    // consulta SQL para insertar los datos
    $sql = "INSERT INTO autoevaluacion (nombre, programa_educativo_id, matricula, acuerdos, comunicacion, respeto, trabajo, promedio_total,id_materia) 
            VALUES ('$nombre', '$programa_educativo_id', '$matricula', '$acuerdos', '$comunicacion', '$respeto', '$trabajo','$promedio_total','$id_materia')";


    // Ejecutar la consulta y verificar si se ejecutó correctamente
    if ($conn->query($sql) === TRUE) {
        echo "<script> 
        alert ('Se han aguardado correctamente :)');
        window.location.href = 'seleccionar.php';
    </script>";
    } else {
        echo "Error al almacenar los datos: " . $conn->error;
    }
}
// Cerrar la conexión
$conn->close();
?>

