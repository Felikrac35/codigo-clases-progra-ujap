<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    

    $usuario = $_POST['usuario'] ?? '';
    $clave = $_POST['clave'] ?? '';
    
    if ($usuario == 'prueba' && $clave == '1234') {
   
        $_SESSION['usuario'] = $usuario; 
        
        
        header("Location: menu.php");
        exit(); 
        
    } else {
        // Mensaje de error si fallan las credenciales
        echo "<h1>Usuario o contraseña incorrectos</h1>";
        header("Location: login.php");
        exit();
    }                       
}else {
header("Location: menu.php");
        exit(); 
}

?>