<head>
    <title> ingrese sus datos </title>


</head>
<body>
 

    
    <h1><strong> Indique sus datos porfavor </strong></h1> 
    
    

    <form action="process_login.php" method="POST">
        <input type="text" name="nombre" placeholder="indique nombre"><br>
        <input type="email" name="correo" placeholder="indique email"><br>
        <input type="password" name="clave" placeholder="indique su clave"><br>
        <input type="date" name="fecha"><br>
        <input type="time" name="tiempo"><br>
        <br>
        <select name="lenguajes" id="leng">
            <option value="PHP">PHP</option>
            <option value="C+">C+</option>
            <option value="PYTHON">PYTHON</option>
            <option value="C#">C#</option>
            <option value="JAVA">JAVA</option>
        </select>
        <br><br>
        <input type="submit" value="Enviar Datos">
    </form> 
</body>   
</html> 