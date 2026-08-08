<?php
session_start();

// ------------------------------------------------------------------
// 1. BACKEND: Procesa la petición cuando JS envía el formulario (POST)
// ------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    require_once 'conexion.php';

    $data = json_decode(file_get_contents('php://input'), true);

    $usuario  = trim($data['usuario'] ?? $_POST['usuario'] ?? '');
    $password = $data['password'] ?? $_POST['password'] ?? ''; // Sin trim() para respetar la clave exacta

    if (empty($usuario) || empty($password)) {
        http_response_code(400);
        echo json_encode([
            'status'  => 'error',
            'message' => 'Por favor, ingresa usuario y contraseña.'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Llamada al procedimiento almacenado
    $stmt = $conn->prepare("CALL sp_obtener_usuario(?)");

    if ($stmt) {
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($user = $result->fetch_assoc()) {
            // Validación únicamente mediante hash seguro
            if (password_verify($password, $user['password'])) {
                
                // Previene Session Fixation
                session_regenerate_id(true);

                $_SESSION['usuario_id']     = $user['id'];
                $_SESSION['usuario_nombre'] = $user['nombre'];
                $_SESSION['usuario_login']  = $user['usuario'];
                $_SESSION['usuario_rol']    = $user['rol']; 

                $stmt->close();
                $conn->next_result(); // Necesario para limpiar el buffer tras un CALL en MySQLi

                $destino = ($user['rol'] === 'admin') ? 'admin.php' : 'index.php';

                echo json_encode([
                    'status'   => 'success',
                    'message'  => '¡Acceso concedido! Redirigiendo...',
                    'redirect' => $destino
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
        }
        
        $stmt->close();
        $conn->next_result(); // Limpia los resultados pendientes de la conexión

        // Respuesta genérica para evitar enumeración de usuarios
        http_response_code(401);
        echo json_encode([
            'status'  => 'error',
            'message' => 'Usuario o contraseña incorrectos.'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    } else {
        http_response_code(500);
        echo json_encode([
            'status'  => 'error',
            'message' => 'Error al procesar la solicitud en la base de datos.'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
}

// ------------------------------------------------------------------
// 2. FRONTEND: Interfaz HTML + JavaScript (Petición GET normal)
// ------------------------------------------------------------------
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Sistema de Ventas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --verde-menta: #2eC4b6;
            --verde-menta-hover: #22a397;
            --negro-principal: #111111;
            --negro-suave: #222222;
            --blanco: #ffffff;
            --gris-fondo: #f4f7f6;
        }

        body {
            background-color: var(--gris-fondo);
            color: var(--negro-principal);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-card {
            background-color: var(--blanco);
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            max-width: 420px;
            width: 100%;
        }

        .login-header {
            text-align: center;
            margin-bottom: 1.8rem;
        }

        .login-title {
            color: var(--negro-principal);
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .badge-brand {
            display: inline-block;
            width: 50px;
            height: 6px;
            background-color: var(--verde-menta);
            border-radius: 10px;
            margin-top: 6px;
        }

        .form-label {
            color: var(--negro-suave);
            font-size: 0.9rem;
        }

        .form-control {
            border: 1.5px solid #d1d5db;
            border-radius: 8px;
            padding: 0.65rem 0.85rem;
            transition: border-color 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        }

        .form-control:focus {
            border-color: var(--verde-menta);
            box-shadow: 0 0 0 0.25rem rgba(46, 196, 182, 0.25);
        }

        .btn-mint {
            background-color: var(--verde-menta);
            color: var(--negro-principal);
            font-weight: 700;
            border: none;
            border-radius: 8px;
            padding: 0.75rem;
            transition: all 0.2s ease-in-out;
        }

        .btn-mint:hover {
            background-color: var(--verde-menta-hover);
            color: var(--blanco);
            transform: translateY(-1px);
        }

        .btn-mint:disabled {
            background-color: #a3e4d7;
            color: #666666;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border-color: #f5c6cb;
            border-radius: 8px;
        }

        .alert-success {
            background-color: #d1e7dd;
            color: #0f5132;
            border-color: #badbcc;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card login-card p-4">
        <div class="login-header">
            <h3 class="login-title mb-1">Acceso al Sistema</h3>
            <div class="badge-brand"></div>
        </div>

        <div id="alertBox" class="alert d-none text-center p-2 mb-3" role="alert"></div>

        <form id="loginForm">
            <div class="mb-3">
                <label for="usuario" class="form-label fw-bold">Usuario</label>
                <input type="text" id="usuario" class="form-control" placeholder="Ingresa tu usuario" required autocomplete="username">
            </div>

            <div class="mb-4">
                <label for="password" class="form-label fw-bold">Contraseña</label>
                <input type="password" id="password" class="form-control" placeholder="••••••••" required autocomplete="current-password">
            </div>

            <button type="submit" id="btnSubmit" class="btn btn-mint w-100">Entrar</button>
        </form>
    </div>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const alertBox = document.getElementById('alertBox');
    const btnSubmit = document.getElementById('btnSubmit');

    const usuario = document.getElementById('usuario').value.trim();
    const password = document.getElementById('password').value;

    alertBox.className = 'alert d-none';
    btnSubmit.disabled = true;

    try {
        const response = await fetch('login.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ usuario, password })
        });

        const data = await response.json();

        alertBox.classList.remove('d-none');

        if (response.ok) {
            alertBox.className = 'alert alert-success text-center p-2 mb-3';
            alertBox.textContent = data.message;
            
            setTimeout(() => {
                window.location.href = data.redirect;
            }, 1000);
        } else {
            alertBox.className = 'alert alert-danger text-center p-2 mb-3';
            alertBox.textContent = data.message;
            btnSubmit.disabled = false;
        }
    } catch (error) {
        alertBox.classList.remove('d-none');
        alertBox.className = 'alert alert-danger text-center p-2 mb-3';
        alertBox.textContent = 'Error al conectar con el servidor.';
        btnSubmit.disabled = false;
    }
});
</script>

</body>
</html>