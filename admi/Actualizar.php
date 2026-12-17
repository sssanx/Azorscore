<?php
include("../base_conn.php");

// Obtener los datos del formulario a través del método POST
$matricula = $_POST['matricula'];
$nombre = $_POST['nombre'];
$email = $_POST['email'];

// Preparar la consulta SQL para actualizar el usuario basado en la matrícula
$sql = "UPDATE usuarios SET nombre = ?, email = ? WHERE matricula = ?";
$stmt = $conn->prepare($sql);

// Verificar si la preparación fue exitosa
if ($stmt === false) {
    die("Error al preparar la consulta: " . $conn->error);
}

// Vincular los parámetros (usando $email en lugar de $correo)
$stmt->bind_param("sss", $nombre, $email, $matricula);

// Ejecutar la consulta
if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo "<script>
        alert('SE HA ACTUALIZADO DE MANERA CORRECTA');
        window.location.href = 'arrojar_usuarios.php';
        </script>";
    } else {
        echo "<script>
        alert('No se actualizó ningún registro. Verifica que la matrícula exista y que los datos sean diferentes a los actuales.');
        window.location.href = 'arrojar_usuarios.php';
        </script>";
    }
} else {
    echo "Error al actualizar el registro: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>