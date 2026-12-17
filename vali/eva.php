<?php  
include("base_conn.php");
    $nombre = $_POST['nombre'];
    $programa_educativo_id = $_POST['programa_educativo_id'];
    $matricula = $_POST['matricula'];
    $acuerdos = $_POST['acuerdos'];
    $comunicacion = $_POST['comunicacion'];
    $respeto = $_POST['respeto'];
    $trabajo = $_POST['trabajo'];

     $sql = "INSERT INTO autoevaluacion (nombre, programa_educativo, matricula, acuerdos, comunicacion, respeto, trabajo) 
            VALUES ('$nombre', '$programa', '$matricula', $acuerdos, $comunicacion, $respeto, $trabajo)";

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

