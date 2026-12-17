<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Evaluaciones</title>
    <link rel="stylesheet" href="../ver1.css">
</head>
<body>
    <div class="container">

    <h2>Autoevaluación</h2>

    <form method="GET">
            <label for="programa_educativo_id"></label>
            <select name="programa_educativo_id" id="programa_educativo_id" required>
                <option value="">--Programa educativo--</option>
                <option value="2">TSU Tecnologia de la Informacio Area Desarollo de Software</option>
                <option value="1">TSU Sistemas Automotriz</option>
                <option value="3">TSU Procesos Alimentarios</option>
                        <option value="4">TSU Desarrollo de Negocios Área Mercadotenia</option>
                        <option value="5">TSU Agricultura Sustentable y Protegida</option>
                        <option value="6">TSU Logística,Área Cadena de Suministros</option>
                        <option value="7">TSU Operaciones Comerciales Internacionales
                            ,Área Clasificación Aranceleria y Despacho Aduadero
                        </option>
                        <option value="8">TSU Mantenimiento,Área industrial</option>
            </select><br><br>
            
            <div class="form-group">
                <label for="id_maestro"></label>
                <select name="id_maestro" id="id_maestro">
                    <option value="">Selecciona tu maestro</option>
                    <option value="1">Janet Miguel Martínez</option>
                    <option value="2">Fernando Vega Guzmán</option>
                    <option value="3">Christian Nava Hernández</option>
                    <option value="4">Anallely Bautista Luna</option>
                    <option value="5"></option>
                    <option value="6"></option>
                </select>
            </div><br>

            
            <div class="form-group">
                <label for="id_materia"></label>
                <select name="id_materia" id="id_materia">
                    <option value="">--Seleccione una materia--</option>
                    <option value="1">Álgebra</option>
                    <option value="2">Base de datos</option>
                    <option value="3">Inglés</option>
                    <option value="4">Aplicaciones web</option>
                    <option value="none">.</option>
                </select>
            </div><br>

            <div class="fondo">
        <input type="text" name="buscar_nom" id="buscar_nom" placeholder="Buscar">
            </div><br>



            <button type="submit" class="btn">Filtrar</button>
    </form>

    <table>
            <tr>
                <th>Nombre del Alumno</th><br>
                <th>Fecha de Envío</th>
                <th>Promedio Autoevaluacion</th>
                <th>programa educativo</th>
                        </tr>

            <?php
            include("../base_conn.php");
            // este nos va a servir para recibir datos atraves de una URL() ,cuando
            //se envia desde el formulario y se envia como parametro( )URL--->GET

            //?? : este es un operador que verifica si una variable esta definida
            $buscar_nom = $_GET['buscar_nom'] ?? ''; //esta variable busca el valor que queramos encontrar atraves del metodo get y 
            //se busca en la consulta como get recibi pero tambien envia datos al servidor entonces vamos a buscar esa nombre en base 
            //ala base de datos, si no se escribe nada lo pone como un valor predeterminado
            $materia = $_GET['id_materia'] ?? ''; // de igual manera para materia selecciona una materia y con el metodo get almacena 
            //lo que el usuario selecciono y lo envia ala consulta
            //$carrera = $_GET['carrera'] ?? ''; 

            $id_maestro =$_GET['id_maestro'] ??'';

            $carrera=$_GET['programa_educativo_id'] ??'';

        // sql: nombre....promedio_total , estamos indicado que queremos acceder a esos datos por medio 
        //de la consulta  donde esta autoevaluacion
        $sql = "SELECT nombre, fecha, promedio_total,programa_educativo_id FROM autoevaluacion WHERE id_materia LIKE '%$materia%' AND nombre 
        LIKE '%$buscar_nom%' AND programa_educativo_id LIKE '%$carrera%'";
 //id_materia LIKE '%$materia%': aqui filtramos los resultados donde id_materia conincida con materia , id_materia es en la base de datos
 //  like se utiliza para buscar una conlumna especifica en la base , junto con % representa como caracteres en en esta caso %materia
 //entonces junto con LIKE esta buscamos un valor igual en la base para poder filtrarlo o mostrar los resultados buscados

           $result = $conn->query($sql);

           // Verificamos si la consulta fue correct
    if ($result === false) {
     echo "Error en la consulta: " . $conn->error; // M
    } else {

            //while->es un bucle que se repite mientras haya 
            //filas para procesar el conjunto de resultados.
            //if nos ayuda a verificar si hay filas en el resultado
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {//el fecth accede a los datos de cada fila
                        //y los almacena los datos. 
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row["nombre"]) . "</td>";//<td> es para contenido con tr->fila
                        echo "<td>" . htmlspecialchars($row["fecha"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["promedio_total"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["programa_educativo_id"]) . "</td>";
                         echo "</tr>";
                    }
                } else {
                    echo "<tr><td>No se encontraron evaluaciones</td></tr>";
                }
            }
            
            $conn->close();
            ?>
        </table>
        
        <a href="auto.php?programa_educativo_id=<?php echo $carrera; ?>&id_materia=<?php echo $materia; ?>">Descargar PDF</a>
<!-- Aquí enviamos los parámetros de programa y materia. Los parámetros son la información que se envía a un servidor 
 a través de una URL (que nos redirige a una página web). Usamos el símbolo & para separar los diferentes parámetros. -->

</body>

</html>
