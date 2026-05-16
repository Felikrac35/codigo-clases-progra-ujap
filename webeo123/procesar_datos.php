<html>
    <head>
        <title> recibe </title>
    </head>
    <body>
        <form action = "index.php" method = "GET"
        </form> 
        <link rel="stylesheet" href="estilo.css">
    </body>
    
</html>
<?php
echo "los datos son";
print_r($_POST);
$nombre = $_POST['nombre']??'';
$email = $_POST['correo']??'';
$date = $_POST['fecha']??'';
$time = $_POST['tiempo']??'';
$lenguajes = $_POST['lenguajes']??'';
$clave= $_POST['clave']??'';
echo 'datos '.$nombre.' '.$email.' '.$date.' '.$time.' '.$lenguajes.' '.$clave;
echo "<img src = 'https://www.recreoviral.com/wp-content/uploads/2017/01/gato-robando-comida-3.gif' alt = 'gato roba' width = 200 height = 200 />" 
?>