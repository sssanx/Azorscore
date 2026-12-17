<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selección de Evaluación</title>
    <link rel="stylesheet" href="seleccionarr.css">
</head>
<body>

<div class="container">
        <h2>Selecciona el tipo de evaluación</h2><br>
        <form id="redirijir">
            <div class="form-group">
                <label for="seleccionarPagina">Tipo de Evaluación:</label>
                <select id="seleccionarPagina">
                    <option value="Evaluacion.html">Autoevaluación</option>
                    <option value="Coevaluacion.html">Coevaluacion</option>
                </select>
            </div>
            <button type="button" class="btn" onclick="Pagina()">Ir</button>
<!---Se encarga de obtener el valor seleccionado del select y redirigir la página.-->
        </form>
    </div>
    <script>
        function Pagina() {
            // Obtener el valor seleccionado del select
            var seleccion = document.getElementById("seleccionarPagina").value;// selecciona el elemento select del HTML que tiene el id "seleccionarPagina".
            //declare una variable seleccion donde va almacenar lo que tenga del select,
            // Redirigir a la URL seleccionada
            window.location.href = seleccion;
            //url es una dirección única que identifica la ubicación de un recurso en internet.
        }
    </script>
</body>
</html>