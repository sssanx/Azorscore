<?php
include("../base_conn.php");

// Verificamos si se recibió una URL para eliminar la matrícula
$matricula = $_GET['matricula'] ??'';//tambien se utiliza para mandar datos de un formulario,
// es como un cache se almacena de manera tempral.

// Consultamos en la base de datos para eliminar el usuario con la matrícula
$query = "DELETE FROM usuarios WHERE matricula = ?";

// Preparar la sentencia
$stmt = $conn->prepare($query);
// Preparar la sentencia
$stmt = $conn->prepare($query);
// Verificar si la preparación fue exitosa
if ($stmt === false) {
    die("Error en la preparación de la consulta: " . $conn->error);
}
// Vinculamos los parámetros
$stmt->bind_param("s", $matricula); 

//$conexion es una variable para la conexión a la base de datos 
// que permite enviar una consulta SQL al servidor de la base de datos.
if ($stmt->execute() === TRUE) { // query devuelve TRUE si la consulta se ejecutó 
    echo "<script>
        alert('Se han borrado correctamente');
        window.location.href='arrojar_usuarios.php';
    </script>";
} else {
    echo "Ha ocurrido un error.";
}
?>
