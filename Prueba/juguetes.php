<?php
// Activamos las sesiones para guardar datos del usuario
session_start();

// Guardamos los datos que llegaron desde el formulario
$_SESSION['nombre'] = $_POST['nombre'];
$_SESSION['correo'] = $_POST['correo'];
$_SESSION['genero'] = $_POST['genero'];

// Mostramos el encabezado HTML
echo "
<!DOCTYPE html>
<html>
<head>
    <title>Juguetes</title>
</head>
<body>

<!-- Mostramos el nombre del usuario -->
 <h2 style=text-align:center;> Gracias por confiar en nosotros ". $_SESSION['nombre'] . "
 <br> <br>
<h2 style=text-align:center;> Estos son los juguetes que te recomendamos:</p>
<hr>

";

// Creamos un array “falso” con juguetes.
// Luego lo reemplazaremos por datos que vengan de MySQL.
$juguetes = [
    ["nombre" => "Carrito Hot Wheels", "precio" => 150, "genero" => "niño", "imagen" => "img/hotwheels.jpg"],
    ["nombre" => "Pelota Avengers", "precio" => 200, "genero" => "niño", "imagen" => "img/avengers.jpg"],
    ["nombre" => "Muñeca Barbie", "precio" => 300, "genero" => "niña", "imagen" => "img/barbie.jpg"],
    ["nombre" => "Cocina Pequeña", "precio" => 600, "genero" => "niña", "imagen" => "img/cookhome.jpg"],
    ["nombre" => "Cepillo", "precio" => 233.04, "genero" => "unicornio", "imagen" => "img/CepilloparaCaballo.jpg"],
    ["nombre" => "Arcoiris", "precio" => 999.99, "genero" => "unicornio", "imagen" => "img/arcoiris.png"],
];

// Recorremos cada juguete con un ciclo foreach
foreach ($juguetes as $item) {

    // Solo mostramos los juguetes que coinciden con el género del usuario
    if ($item["genero"] == $_SESSION["genero"]) {

        // Mostramos el juguete encontrado
    }
}

echo "<table border='1' style='width:100%; text-align:center;'>";

// Empezamos la fila de imágenes
echo "<tr>";
foreach ($juguetes as $item) {
    if ($item["genero"] == $_SESSION["genero"]) {
        echo "<th>
                <img src='" . $item['imagen'] . "' alt='" . $item['nombre'] . "' width='250'>
                </th>";
    }
}
echo "</tr>";

// Fila de descripciones
echo "<tr>";
foreach ($juguetes as $item) {
    if ($item["genero"] == $_SESSION["genero"]) {
        echo "<td>" . $item['nombre'] . "<br>$" . $item['precio'] . "</td>";
       
    }
}
echo "</tr>";

// Fila de botones
echo "<tr>";
foreach ($juguetes as $item) {
    if ($item["genero"] == $_SESSION["genero"]) {
        echo "<td>
                <form action='enviar_correo.php' method='POST'>
                    <input type='hidden' name='juguete' value='" . $item['nombre'] . "'>
                    <input type='hidden' name='precio' value='" . $item['precio'] . "'>
                    <button type='submit'>Enviar</button>
                </form>
                
                </td>";
                
              
    }
}
echo "</tr>";
echo "</table>";

echo '  <h3> Estas imagenes fueron sacadas de internet solo con fines educativos. No tengo derechos sobre ellas.
<br>
<h4 https://www.navetsa.mx/productos-veterinarios/cepillo-para-caballo/?srsltid=AfmBOopQG0cG-scI6sptc5GSaKqNR3wZLg-U36hONeaowOxT-hrwgejU>
<br>
https://www.aquateknica.com/por-que-hay-tantos-tipos-de-arcoiris/ 
<br>
https://www.fabricajuguetes.com/product/mi-primera-cocina-cookhome/
<br>
https://www.amazon.com.mx/Barbie-Plastic-Fashion-Travel-Figure/dp/B0D8JZKCCY
<br>
https://www.amazon.com.mx/Marvel-Avengers-Spiderman-pelota-recreo/dp/B0DHFRGXH4
<br>
https://www.amazon.com.mx/Ferrari-Stradale-191-250-Veh%C3%ADculo/dp/B0FH2X949H/ref=asc_df_B0FH2X949H?mcid=3d0bf2681b263db08d8119318494a12c&tag=gledskshopmx-20&linkCode=df0&hvadid=710049033098&hvpos=&hvnetw=g&hvrand=17233353383267464920&hvpone=&hvptwo=&hvqmt=&hvdev=c&hvdvcmdl=&hvlocint=&hvlocphy=9197653&hvtargid=pla-2440863909773&psc=1&language=es_MX&gad_source=1


 ';

// Cerramos el HTML
// Cerramos el HTML
echo "
</body>
</html>
";

?>

