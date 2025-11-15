<?php
// primera linea super basica para programar en php
echo'

<!DOCTYPE html>
<html>
<head>
    <title>Registro</title>
</head>
<body>                  
';
//basicamente todo lo de arriba es necesario para crear un formulario en html

echo "<div style='width:300px;height:150px; margin:auto; text-align:center;'>
        <form> <h1>Necesitamos tus datos</h1>   </form>
      </div>";

//encabezado del formulario, h1 es el texto mas grande, h2 es mas pequeño y asi nos vamos
echo'
<!-- Formulario que enviará los datos a juguetes.php -->
<form action="juguetes.php" method="POST">
';
//aqui empieza el formulario, los datos que escriba el usuario se iran a juguetes.php usando el metodo post
//  y post es una forma segura de hacer eso

echo '
        <h2 style=text-align:center;><!-- Campo para escribir el nombre -->
    <label>Nombre:</label><br>
    <input type="text" name="nombre" required><br><br></h2>

        <h2 style=text-align:center;><!-- Campo para escribir el correo -->
    <label>Correo:</label><br>
    <input type="email" name="correo" required><br><br></p>
      

    

    
    ';
    //aqui se crean los campos para que el usuario escriba su nombre y correo, br es un salto de linea (como en ensamblador), 
    //basicamente guardamos lo que el usuario escriba en variables llamadas nombre y correo y saltamos dos lineas para que se vea mejor
echo'
    <!-- Selección de género -->
    <label>Género:</label><br>
    <select name="genero" required>
        <option value="niño">Niño</option>
        <option value="niña">Niña</option>
        <option value="unicornio">Unicornio</option>
    </select><br><br>

    <!-- Botón que envía el formulario -->
    <button type="submit">Enviar</button>

</form>

</body>
</html>

';

// ya al final creamos un menu desplegable para que el usuario seleccione su genero, y un boton para enviarlo a otro archivo, 
//basicamente llamamos a form action de arriba y bueno cerramos html y todo eso
?>
