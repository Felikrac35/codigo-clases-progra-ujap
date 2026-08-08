<?php
session_start();
header('Content-Type: application/json');
require_once 'conexion.php';

// VERIFICACIÓN DE SEGURIDAD (QA): Solo usuarios logueados con rol de 'admin' pueden ejecutar esto
if (!isset($_SESSION['usuario_id']) || ($_SESSION['usuario_rol'] ?? '') !== 'admin') {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Acceso denegado. Permisos insuficientes.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$accion = $data['accion'] ?? $_GET['accion'] ?? '';

// --- ACCIÓN: LISTAR USUARIOS ---
if ($accion === 'listar') {
    $stmt = $conn->prepare("SELECT id, usuario, nombre, rol FROM usuarios ORDER BY id DESC");
    $stmt->execute();
    $result = $stmt->get_result();
    $usuarios = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    echo json_encode(['status' => 'success', 'data' => $usuarios], JSON_UNESCAPED_UNICODE);
    exit;
}

// --- ACCIÓN: CREAR O EDITAR USUARIO ---
if ($accion === 'guardar') {
    $id       = intval($data['id'] ?? 0);
    $usuario  = trim($data['usuario'] ?? '');
    $nombre   = trim($data['nombre'] ?? '');
    $password = trim($data['password'] ?? '');
    $rol      = trim($data['rol'] ?? 'vendedor');

    if (empty($usuario) || empty($nombre)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'El usuario y nombre son obligatorios.'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($id > 0) {
        // ACTUALIZAR USUARIO EXISTENTE
        if (!empty($password)) {
            // Si ingresó nueva contraseña, se encripta
            $pass_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE usuarios SET usuario = ?, nombre = ?, password = ?, rol = ? WHERE id = ?");
            $stmt->bind_param("ssssi", $usuario, $nombre, $pass_hash, $rol, $id);
        } else {
            // Si dejó el campo de contraseña vacío, se mantiene la actual
            $stmt = $conn->prepare("UPDATE usuarios SET usuario = ?, nombre = ?, rol = ? WHERE id = ?");
            $stmt->bind_param("sssi", $usuario, $nombre, $rol, $id);
        }
    } else {
        // CREAR NUEVO USUARIO
        if (empty($password)) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'La contraseña es obligatoria para nuevos usuarios.'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $pass_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO usuarios (usuario, nombre, password, rol) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $usuario, $nombre, $pass_hash, $rol);
    }

    if ($stmt->execute()) {
        $stmt->close();
        echo json_encode(['status' => 'success', 'message' => 'Usuario guardado correctamente.'], JSON_UNESCAPED_UNICODE);
    } else {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'El usuario ya existe o hubo un error en la BD.'], JSON_UNESCAPED_UNICODE);
    }
    exit;
}

// --- ACCIÓN: ELIMINAR USUARIO ---
if ($accion === 'eliminar') {
    $id = intval($data['id'] ?? 0);

    // Evitar que el administrador se elimine a sí mismo
    if ($id === $_SESSION['usuario_id']) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'No puedes eliminar tu propia cuenta de administrador.'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $stmt->close();
        echo json_encode(['status' => 'success', 'message' => 'Usuario eliminado con éxito.'], JSON_UNESCAPED_UNICODE);
    } else {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'No se pudo eliminar el usuario.'], JSON_UNESCAPED_UNICODE);
    }
    exit;
}
?>