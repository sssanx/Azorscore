<?php
include("base_conn.php");

// Verificar si se han enviado los datos del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recibir datos del formulario
    $nombre = $_POST['nombre'];
    $programa_educativo_id = $_POST['programa_educativo_id'];
    $nombre_compa = $_POST['nombre_compa'];
    $honesto = $_POST['honesto'];
    $responsable = $_POST['responsable'];
    $leal = $_POST['leal'];
    $trabajado = $_POST['trabajado'];
    $id_materia=$_POST['id_materia'];
    $id_maestro=$_POST['id_maestro'];


    // Calcular el promedio total
    $promedio_total = ($honesto + $responsable + $leal + $trabajado) / 4;

    // Insertar datos en la tabla de coevaluaciones
    $sql = "INSERT INTO coevaluaciones (nombre, programa_educativo_id, nombre_compa, honesto, responsable, leal, trabajado_en_equipo, promedio_total, id_materia, id_maestro)
            VALUES ('$nombre', '$programa_educativo_id', '$nombre_compa', '$honesto', '$responsable', '$leal', '$trabajado', '$promedio_total', '$id_materia','$id_maestro')";

    if ($conn->query($sql) === TRUE) {
        echo "<script> 
        alert('Se ha enviado correctamente :)');
        window.location.href = 'seleccionar.php';
        </script>";
    } else {
        echo "Error al enviar la coevaluación: " . $conn->error;
    }
}
$conn->close();
?>