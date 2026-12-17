<?php
session_start();//para que podamos almacenar al usuario

include("base_conn.php");

$matricula = $_POST['matricula'];
$password = $_POST['password'];


// 
$stmt = $conn->prepare("SELECT * FROM usuarios WHERE matricula = ? AND password = ?");
// En lugar de insertar directamente las variables en la consulta, se utilizan marcadores de 
//posición (?). Esto nos  ayuda a prevenir inyecciones SQL,ya que son enviados de forma 
//separada de la consulta SQL.

$stmt->bind_param("ss", $matricula, $password);//usamos despues bind_param para asociar las variables de los
//marcadores de posicion(?), y toma dos argumentos que son variables de tipo cadena se pone "ss" indica el tipo de datos

$stmt->execute();//ejecutamos la consulta una vez ya que los parametros esten vinculados
//los parámetros son marcadores que se reemplazan por datos específicos al ejecutar la consulta.

$result = $stmt->get_result();//utilizamos esto para obtener los resultados 

// Verificamos si la consulta fue exitosa
if ($result === false) {
    die("Error en la consulta SQL: " . $conn->error);
}

// Verificamos si se encontraron resultados
if ($result->num_rows > 0) {
    $rows = $result->fetch_assoc(); // Obtiene la primera fila del resultado
    $_SESSION['user_id'] = $rows['id'];
    $_SESSION['tipo_usuario'] = $rows['tipo_usuario'];

    // Redirigir según el tipo de usuario
if ($rows['tipo_usuario'] == 'administrador') {
    header("Location: admi/admi.html");
} else {
    header("Location: seleccionar.php");
}
} else {

    echo "<script>
            alert('Error al iniciar sesión. Usuario o contraseña incorrectos.');
            window.location.href = 'index.html';
          </script>";
}

// Cerrar conexión
$stmt->close();
$conn->close();
?>
