<?php
include("base_conn.php");

    
    $nombre = $_POST['nombre'];
    $programa_educativo_id = $_POST['programa_educativo_id'];
    $matricula = $_POST['matricula'];
    $acuerdos = $_POST['acuerdos'];
    $comunicacion = $_POST['comunicacion'];
    $respeto = $_POST['respeto'];
    $trabajo = $_POST['trabajo'];
    
    // Calcular el promedio total
    $promedio_total = ($acuerdos + $comunicacion + $respeto + $trabajo) / 4;

    // consulta SQL para insertar los datos
    $sql = "INSERT INTO autoevaluacion (nombre, programa_educativo_id, matricula, acuerdos, comunicacion, respeto, trabajo, promedio_total) 
            VALUES ('$nombre', '$programa_educativo_id', '$matricula', '$acuerdos', '$comunicacion', '$respeto', '$trabajo','$promedio_total')";


    // Ejecutar la consulta y verificar si se ejecutó correctamente
    if ($conn->query($sql) === TRUE) {
        echo "<script> 
        alert ('Se han aguardado correctamente :)');
        window.location.href = 'home.php';
    </script>";
    } else {
        echo "Error al almacenar los datos: " . $conn->error;
    }
// Cerrar la conexión
$conn->close();
?>

