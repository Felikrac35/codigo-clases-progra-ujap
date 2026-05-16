<?php
SESSION_START();
// Tu código PHP aquí
//print_r($_SESSION);
$usuario = $_SESSION['usuario'] ?? '';
?>
<html>
    <head>
        <title>PHP menu</title>
        <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="estilo.css">
    </head>


<body>
    <p class="texto-usuario">Usuario: <?php echo $usuario; ?></p>
    <img src='https://i.pinimg.com/originals/ca/6c/74/ca6c744333366d89b3824449cb844c2e.gif' alt='gato salta' width="200" height="200" />
        <nav>
        <ul class="nav nav-pills">
    <li class="nav-item">
      <a class="nav-link" href="#scrollspyHeading1">juego</a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="#scrollspyHeading2">info</a>
    </li>
    <li class="nav-item dropdown">
      <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">Dropdown</a>
      <ul class="dropdown-menu">
        <li><a class="dropdown-item" href="#scrollspyHeading3">algo</a></li>
        <li><a class="dropdown-item" href="#scrollspyHeading4">algo</a></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item" href="http://localhost/alumnos/login.php">salida</a></li>
      </ul>
    </li>
  </ul>
    </nav>
 <script src="bootstrap/js/bootstrap.bundle.min.js"></script>0
</body> 