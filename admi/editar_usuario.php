<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="editar_usuari.css">
    <title>Editar Alumno</title>
</head>
<body>
    <div class="container">
    <h1>Editar Alumno</h1><br>
    <form action="Actualizar.php" method="post">
        
        <input type="text" name="matricula" value="" placeholder="Ingresa tu matricula"><br><br>

        <input type="text" name="nombre" value="" placeholder="Ingresa un nuevo nombre"><br><br>

        <input type="text" name="email" value="" placeholder="Ingresa un nuevo correo">

        <!--<input type="submit" name="enviar" value="Actualizar">-->
        <button class="btn" type="submit">Actualizar</button>
    </form>
    </div>
</body>
</html>
