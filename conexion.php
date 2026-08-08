<?php
$host = 'localhost';
$user = 'root';
$password = '';
$db = 'taller_ventas';

$conn = new mysqli($host, $user, $password, $db);

if ($conn->connect_error){
    die("Error critico de conexion:".$conn->connect_error);
}
$conn->set_charset("utf8mb4");
//echo"Conexion exitosa";
?>