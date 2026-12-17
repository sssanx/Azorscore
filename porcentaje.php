<?php
include("base_conn.php");//parametro->modifica el comportamiento en la base 

// Realizar una consulta para obtener el promedio general
//AVG  calcula el promedio de los valores en la columna porcentaje.
$sql = "SELECT AVG(porcentaje) as promedio_total FROM coevaluaciones";//parametro contiene la query
$result = $conn->query($sql);//parametro , metodo query, ->son bloques de código que realizan tareas específicas
//Se ejecuta la consulta SQL y devuelve el resultado.

if ($result->num_rows > 0) {//metodo num_row devuelve las filas como un array y para acceder a ello
    // Obtener la fila de resultados como un array asociativo
    $row = $result->fetch_assoc();//parametro
    
    // Acceder al valor usando la clave 'promedio_general'
    $promedio_total = $row['promedio_total'];// el array asociativo puede acceder a cada valor 
    //en la fila utilizando una clave que corresponde al nombre del campo en la base de datos
    echo "Promedio General de Porcentajes: " . number_format($promedio_total, 2) . "%";
    //numbre_format se usa para limitar decimales con un 2 y tambien redondea
} else {
    echo "No hay coevaluaciones para calcular el promedio general.<br>";
}

// Cerrar la conexión
$conn->close();//metodo ->Cierre de la conexión con la base de datos.
?>
