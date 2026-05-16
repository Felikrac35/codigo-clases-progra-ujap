<html>
<head>
    <title>Login</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Tu estilo personalizado -->
    <link rel="stylesheet" href="estilo.css"> 
</head>

    <!-- Contenedor principal que centra todo vertical y horizontalmente -->
    <div class="d-flex flex-column justify-content-center align-items-center vh-100">
        
        <!-- Sección del título y el GIF -->
        <div class="text-center mb-3">
            <h1>Ingrese sus datos</h1>
            <img src='https://i.pinimg.com/originals/ca/6c/74/ca6c744333366d89b3824449cb844c2e.gif' alt='gato salta' width="200" height="200" />
        </div>
        
        <!-- Tarjeta (Card) Centrada -->
        <div class="card" style="width: 18rem;">
            <div class="card-body">
                <h5 class="card-title text-center mb-3">Login</h5>
                
                <form action="process_login.php" method="POST">
                    <div class="mb-3">
                        <input type="text" name="usuario" placeholder="Indique su usuario">
                    </div>
                    <div class="mb-3">
                        <input type="password" name="clave" placeholder="Indique su clave">
                    </div>
                    <div class="d-grid">
                            <div class ="card-body">
                        <button type="submit" class="btn btn-primary">Enviar</button> 
                            </div>
                    </div>
                </form>

            </div>
        </div>

    </div>

    <!-- Bootstrap Script al final del body -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>  
</body>   
</html>