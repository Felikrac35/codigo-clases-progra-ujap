<?php
ob_start();
session_start();

// Activar reporte de errores
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'conexion.php';

$error = "";

// Si la persona entra a login.php sin haber enviado el formulario, limpiamos la sesión anterior
if ($_SERVER['REQUEST_METHOD'] !== 'POST' && isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_unset();
    session_destroy();
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario  = trim($_POST['usuario'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!empty($usuario) && !empty($password)) {
        
        $stmt = $conn->prepare("SELECT id, usuario, password, nombre FROM usuarios WHERE usuario = ?");
        
        if ($stmt) {
            $stmt->bind_param("s", $usuario);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($user = $result->fetch_assoc()) {
                
                // Valida con password_verify O texto plano
                $es_valida = password_verify($password, $user['password']) || ($password === $user['password']);

                if ($es_valida) {
                    $_SESSION['usuario_id']     = $user['id'];
                    $_SESSION['usuario_nombre'] = $user['nombre'];
                    $_SESSION['usuario_login']  = $user['usuario'];

                    $stmt->close();
                    $conn->close();

                    header("Location: index.php");
                    exit();
                } else {
                    $error = "Contraseña incorrecta.";
                }
            } else {
                $error = "El usuario no existe.";
            }
            $stmt->close();
        } else {
            $error = "Error en la consulta: " . $conn->error;
        }
    } else {
        $error = "Por favor, ingresa usuario y contraseña.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Sistema de Ventas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-lg p-4" style="max-width: 400px; width: 100%;">
        <h3 class="text-center mb-4 text-primary fw-bold">Acceso al Sistema</h3>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger text-center p-2" role="alert">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="mb-3">
                <label for="usuario" class="form-label fw-bold">Usuario</label>
                <input type="text" name="usuario" id="usuario" class="form-control" required placeholder="Ingresa tu usuario">
            </div>

            <div class="mb-4">
                <label for="password" class="form-label fw-bold">Contraseña</label>
                <input type="password" name="password" id="password" class="form-control" required placeholder="••••••••">
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Entrar</button>
        </form>
    </div>
</div>

</body>
</html>
<?php ob_end_flush(); ?>