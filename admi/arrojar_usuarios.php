<?php
include("../base_conn.php");

// Consulta SQL para obtener usuarios
$query = "SELECT matricula, nombre, email, tipo_usuario, tiempo FROM usuarios";//Cuando se ejecuta la consulta esta
//recuperando datos de la tabla usuarios en la base de datos, query=consulta

$result = mysqli_query($conn, $query);// Se ejecuta esta consulta usando la conexión $conn 

// Verificamos si se encontraron resultados
if (mysqli_num_rows($result) > 0) { //verifica si hay filas devueltas por la consulta.
    echo "<html><head>";
    echo "<style>
    body{
      font-family: Arial, sans-serif; /* Aqui define la fuente del texto*/
          text-align: center; /* Alinea el texto dentro del contenedor al centro */
          
    }
    h1{
      font-family: Arial, sans-serif; /* Aqui define la fuente del texto*/
       background-color: #006671;
        color: #ffffff;
        width: 100%;
         padding: 10px;
    }
        table {
            width: 100%;
            border-collapse: collapse;/*esta etiqueta como que junta la celdas en uno solo*/
        }
        th, td {
            padding: 28px;//
        }
        th {
            background-color: #f4f4f4;
          
        }
        a:hover {
            text-decoration: underline;
        }
    </style>";

    echo "</head><body>";
    
    echo "<h1>Usuarios Registrados</h1>";
    echo "<table border='1'>";
    echo "<tr>
        <th>Matrícula</th> 
        <th>Nombre</th>
        <th>Correo</th>
        <th>Tipo de Usuario</th>
        <th>Hora de resgristro</th>
    </tr>";
    //encabezado de las tablas-->th , tr coloca una fila

    // Muestra los resultados de cada usuario en la tabla, row=fila

    //td:define la celda de una tabla que contiene datos.

    //bloque repetivo,es un conjunto de instrucciones hasta que se cumpla una condición determinada.
    while ($row = mysqli_fetch_assoc($result)) {//el array asociativo $row interactúa 
        //con los datos que se han recuperado de una consulta a la base de datos
        echo "<tr>";
        echo "<td>{$row['matricula']}</td>";//te dará el valor de la columna matricula.
        echo "<td>{$row['nombre']}</td>";//por que utilize{} esto para que PHP entienda a que debe acceder a la clave
        // matricula del array $row y mostrar su valor.
        echo "<td>{$row['email']}</td>";
        echo "<td>{$row['tipo_usuario']}</td>";
        echo "<td>{$row['tiempo']}</td>";//utilize el TIMESTAMP(marca de time) se registrar automáticamente 
        //la fecha y hora en que se realizó una acción 
        echo "<td><a href='borrar_usu.php?matricula={$row['matricula']}'>Eliminar</a></td>";  // para que use $row,para obtener el valor directamente
        // del array asociativo $row, que contiene los datos del usuario,tambien elimina al usuario de la base de datos
        echo "<td><a href='editar_usuario.php?matricula={$row['matricula']}'>Editar</a></td>";
        //le ponemos el vinculo y despues lo mandamos a llamar la matricula del campo que se trabajo en regristro
        //con array asociativo manda a llamar la matricula por que el array que estan almacenado en la tabla usuarios
        //el atributo href especifica la URL a la que se va a dirigir el enlace. 
            echo "</tr>";
        // utilize echo para imprimir datos, tomando el valor de matricula del array
        // $row y lo inserta directamente en el HTML 
        
        //fecth_assoc ->Es más claro y directo cuando solo necesitas los datos por sus nombres de campo.
    } 

} else {
    echo "No hay usuarios registrados.";
}
?>
