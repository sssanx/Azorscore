<?php
include("base_conn.php");

// Obtener datos del formulario de registro
$nombre = $_POST['nombre']; 
$password = $_POST['password']; 
$email = $_POST['email']; 
$sexo = $_POST['sexo'];
$programa_educativo_id = $_POST['programa_educativo_id'];
$cuatrimestre = $_POST['cuatrimestre'];
$matricula = $_POST['matricula'];
$tipo_usuario = $_POST['tipo_usuario'];

// Preparar la consulta SQL para insertar datos en la tabla
$sql = "INSERT INTO usuarios (nombre, password, email, sexo, programa_educativo_id, cuatrimestre, matricula, tipo_usuario) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";//aqui ya estamos utilizando una consulta preparada , nos damos cuenta por el signo de?
        //ya que eso evite que se filtre los datos, los signos de interrogación (?) son marcadores de posición que se 
        //reemplazarán por los valores reales, esto nos va ayudar a prevenir inyecciones SQL, ya que los valores se envian por 
        //separado 


$stmt = $conn->prepare($sql); // Prepara la consulta

// Verificamos si la preparación fue exitosa
if ($stmt === false) {
    die("Error al preparar la consulta: " . $conn->error);
}

// Vincular los parámetros a los marcadores de posición
$stmt->bind_param("ssssssss", $nombre, $password, $email, $sexo, 
$programa_educativo_id, $cuatrimestre, $matricula, $tipo_usuario);//aqui asociamos los parametros 
//(son marcadores que cambian por datos especificos) aqui indica que son de tipo cadena

// Ejecutar la consulta
if ($stmt->execute()) {
    echo "<script> 
    alert('El registro ha concluido de manera correcta.');
    window.location.href = 'index.html';
    </script>";
} else {
    echo "<script>
    alert('Ha ocurrido un error al realizar el registro.');
    window.location.href = 'index.html';        
    </script>
    HA OCURRIDO UN ERROR AL HACER EL REGISTRO: " . "<br>" . $stmt->error;
}

// Cerrar declaración y conexión
$stmt->close();

$conn->close();
?>
