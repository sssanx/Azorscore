<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../coevaluacion.css">
</head>
<body>

    <div class="container">
    <h2>Coevaluacion Enviadas</h2>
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
            </div><br><br>

            
            <button type="submit" class="btn">Filtrar</button><br><br>
        </form>

    <table>
        <tr>
            <th>Nombre del alumno</th>
            <th>Nombre del Compañero Evaluado</th>
            <th>Fecha de Envío</th>
            <th>Promedio de la Coevaluacion</th>
        </tr>
        <?php
        include("../base_conn.php");

        $carrera=$_GET['programa_educativo_id'] ??'';
        $maestro=$_GET['id_maestro'] ??'';
        $materia=$_GET['id_materia']??'';


        // Consulta SQL
        $sql = "SELECT nombre, nombre_compa, fecha_envio, promedio_total FROM coevaluaciones 
        WHERE programa_educativo_id LIKE ? AND id_maestro LIKE ? AND id_materia LIKE ?";//aqui ponemos marcadores 
        //para los parametros para que se vinculen ,



    // Preparar la sentencia
$stmt = $conn->prepare($sql);

// Vincular parámetros
$likeCarrera = "%$carrera%";//esto contiene el valor de maestro de la variable carrera
$likeMaestro = "%$maestro%";
$likeMateria = "%$materia%";
$stmt->bind_param("sss", $likeCarrera, $likeMaestro, $likeMateria);//aqui primero ponemos el tipo de datos
//que es de txt 'sss' al momento de hacer la consulta asocia la variable $likecarrera que contiene el valor de carrera

// Ejecutamos la consulta
$stmt->execute();

// Obtenemos resultados
$result = $stmt->get_result();

// Verificamos si la consulta fue correcta
if ($result === false) {
    echo "Error en la consulta: " . $stmt->error;
} else {
    // Verificar si hay filas en el resultado
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row["nombre"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["nombre_compa"]) . "</td>";
            echo "<td>" . htmlspecialchars($row['fecha_envio']) . "</td>";
            echo "<td>" . htmlspecialchars($row['promedio_total']) . "</td>";
            echo "</tr>";
        }
            } else {
                echo "<tr><td colspan='4'>No se han encontrado ninguna coevaluacion</td></tr>";
            }
        }
            // colspan establece que la celda debe abarcar 4 columnas
        // Cerrar la conexión
        $conn->close();
        ?>
    </table>
    </div>
</body>
</html>
