<?php
session_start();

// Proteger la vista: solo usuarios autenticados como 'admin'
if (!isset($_SESSION['usuario_id']) || ($_SESSION['usuario_rol'] ?? '') !== 'admin') {
    header('Location: login.php');
    exit;
}

require_once 'conexion.php';

// Limpiar resultados pendientes de MySQL si existen
while ($conn->more_results() && $conn->next_result()) { $conn->use_result(); }

// --- ENDPOINTS API PARA FETCH ---

// 1. Obtener Estadísticas de Ventas
if (isset($_GET['accion']) && $_GET['accion'] === 'estadisticas') {
    header('Content-Type: application/json');
    
    // Consulta para contar ventas y sumar el total generado uniendo la tabla productos
    $sql = "SELECT 
                COUNT(v.venta_id) AS total_ventas,
                COALESCE(SUM(v.cantidad * p.precio), 0) AS total_dinero
            FROM ventas v
            LEFT JOIN productos p ON v.Producto_id = p.producto_id OR v.Producto_id = p.id";

    $result = $conn->query($sql);

    if ($result) {
        $row = $result->fetch_assoc();
        echo json_encode([
            'status' => 'success',
            'data' => [
                'total_ventas' => (int)$row['total_ventas'],
                'total_dinero' => (float)$row['total_dinero']
            ]
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Error al obtener estadísticas: ' . $conn->error
        ]);
    }
    exit;
}

// 2. Listar Usuarios
if (isset($_GET['accion']) && $_GET['accion'] === 'listar') {
    header('Content-Type: application/json');
    
    $result = $conn->query("SELECT id, nombre, usuario, rol FROM usuarios ORDER BY id DESC");
    $usuarios = [];

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $usuarios[] = $row;
        }
        echo json_encode(['status' => 'success', 'data' => $usuarios]);
    } else {
        echo json_encode(['status' => 'error', 'message' => $conn->error]);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Control General</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --verde-menta: #2eC4b6;
            --verde-menta-hover: #22a397;
            --verde-menta-suave: #e6f8f6;
            --negro-principal: #111111;
            --negro-suave: #222222;
            --blanco: #ffffff;
            --gris-fondo: #f4f7f6;
            --amarillo-editar: #d97706;
            --amarillo-editar-hover: #b45309;
            --rojo-eliminar: #e63946;
            --rojo-eliminar-hover: #c1121f;
        }

        body {
            background-color: var(--gris-fondo);
            color: var(--negro-principal);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Navbar */
        .navbar-custom {
            background-color: var(--negro-principal);
            border-bottom: 3px solid var(--verde-menta);
        }

        .navbar-brand {
            font-weight: 800;
            color: var(--blanco) !important;
            letter-spacing: -0.5px;
        }

        /* Tarjetas de Estadísticas */
        .card-stat {
            background: var(--blanco);
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card-stat:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            background-color: var(--verde-menta-suave);
            color: var(--verde-menta);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: bold;
        }

        .text-mint {
            color: var(--verde-menta);
        }

        /* Botones */
        .btn-mint {
            background-color: var(--verde-menta);
            color: var(--negro-principal);
            font-weight: 700;
            border: none;
            transition: all 0.2s ease-in-out;
        }

        .btn-mint:hover {
            background-color: var(--verde-menta-hover);
            color: var(--blanco);
        }

        .btn-outline-mint {
            border: 1.5px solid var(--verde-menta);
            color: var(--verde-menta);
            font-weight: 600;
        }

        .btn-outline-mint:hover {
            background-color: var(--verde-menta);
            color: var(--negro-principal);
        }

        .btn-action-edit {
            background-color: var(--amarillo-editar);
            color: var(--blanco);
            border: none;
            font-weight: 600;
        }

        .btn-action-edit:hover {
            background-color: var(--amarillo-editar-hover);
            color: var(--blanco);
        }

        .btn-action-delete {
            background-color: var(--rojo-eliminar);
            color: var(--blanco);
            border: none;
            font-weight: 600;
        }

        .btn-action-delete:hover {
            background-color: var(--rojo-eliminar-hover);
            color: var(--blanco);
        }

        /* Tarjeta y Tabla */
        .card-custom {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .table thead {
            background-color: var(--negro-principal);
            color: var(--blanco);
        }

        .table thead th {
            border: none;
            padding: 1rem;
            font-weight: 700;
        }

        .table tbody td {
            padding: 0.9rem 1rem;
            vertical-align: middle;
        }

        /* Badges */
        .badge-admin {
            background-color: var(--negro-principal);
            color: var(--verde-menta);
            border: 1px solid var(--verde-menta);
            font-weight: 700;
            padding: 0.45em 0.75em;
        }

        .badge-vendedor {
            background-color: #e5e7eb;
            color: var(--negro-suave);
            font-weight: 600;
            padding: 0.45em 0.75em;
        }

        .modal-header-custom {
            background-color: var(--negro-principal);
            color: var(--blanco);
            border-bottom: 3px solid var(--verde-menta);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom py-3">
  <div class="container">
    <a class="navbar-brand" href="#">
        Admin <span style="color: var(--verde-menta);">Tienda</span>
    </a>
    <div class="d-flex align-items-center">
        <span class="text-light me-3">Hola, <strong><?php echo htmlspecialchars($_SESSION['usuario_nombre'] ?? 'Admin'); ?></strong></span>
        <a href="index.php" class="btn btn-outline-mint btn-sm me-2">Ir a Ventas</a>
        <a href="login.php?action=logout" class="btn btn-action-delete btn-sm">Cerrar Sesión</a>
    </div>
  </div>
</nav>

<div class="container my-5">

    <!-- SECCIÓN DE ESTADÍSTICAS -->
    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <div class="card-stat d-flex align-items-center justify-content-between">
                <div>
                    <p class="text-muted small fw-bold text-uppercase mb-1">Total Ventas Registradas</p>
                    <h2 class="fw-bold mb-0" id="statVentas">0</h2>
                </div>
                <div class="stat-icon">
                    📊
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card-stat d-flex align-items-center justify-content-between">
                <div>
                    <p class="text-muted small fw-bold text-uppercase mb-1">Ingresos Totales Generados</p>
                    <h2 class="fw-bold mb-0 text-mint" id="statDinero">$0.00</h2>
                </div>
                <div class="stat-icon">
                    💵
                </div>
            </div>
        </div>
    </div>

    <!-- SECCIÓN DE USUARIOS -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Gestión de Usuarios</h3>
            <p class="text-muted small mb-0">Administra accesos y permisos del personal</p>
        </div>
        <button class="btn btn-mint px-4 py-2" onclick="abrirModalNuevo()">+ Nuevo Usuario</button>
    </div>

    <!-- Alerta de notificaciones -->
    <div id="alertBox" class="alert d-none" role="alert"></div>

    <!-- Tabla de Usuarios -->
    <div class="card card-custom">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre Completo</th>
                        <th>Usuario</th>
                        <th>Rol</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tablaUsuarios">
                    <!-- Cargado dinámicamente -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal para Crear/Editar Usuario -->
<div class="modal fade" id="modalUsuario" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
      <div class="modal-header modal-header-custom">
        <h5 class="modal-title fw-bold" id="modalTitle">Nuevo Usuario</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formUsuario">
        <div class="modal-body p-4">
            <input type="hidden" id="userId">
            
            <div class="mb-3">
                <label for="userNombre" class="form-label fw-bold">Nombre Completo</label>
                <input type="text" id="userNombre" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="userUsuario" class="form-label fw-bold">Usuario</label>
                <input type="text" id="userUsuario" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="userPassword" class="form-label fw-bold">Contraseña</label>
                <input type="password" id="userPassword" class="form-control" placeholder="Dejar en blanco si no deseas cambiarla">
                <small class="text-muted" id="passHelp">Obligatoria para nuevos usuarios.</small>
            </div>

            <div class="mb-3">
                <label for="userRol" class="form-label fw-bold">Rol de Acceso</label>
                <select id="userRol" class="form-select">
                    <option value="vendedor">Vendedor (Solo Ventas)</option>
                    <option value="admin">Administrador (Acceso Total)</option>
                </select>
            </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-mint px-4">Guardar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const modalBs = new bootstrap.Modal(document.getElementById('modalUsuario'));

document.addEventListener('DOMContentLoaded', () => {
    cargarEstadisticas();
    cargarUsuarios();
});

// Cargar Estadísticas desde el Servidor
async function cargarEstadisticas() {
    try {
        const res = await fetch('admin_usuarios.php?accion=estadisticas');
        const data = await res.json();

        if (data.status === 'success') {
            document.getElementById('statVentas').textContent = data.data.total_ventas;
            
            const totalFormateado = new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'USD'
            }).format(data.data.total_dinero);

            document.getElementById('statDinero').textContent = totalFormateado;
        }
    } catch (e) {
        console.error('Error al obtener estadísticas:', e);
    }
}

// Cargar Lista de Usuarios
async function cargarUsuarios() {
    try {
        const res = await fetch('admin_usuarios.php?accion=listar');
        const data = await res.json();
        
        if (data.status === 'success') {
            const tbody = document.getElementById('tablaUsuarios');
            tbody.innerHTML = '';

            data.data.forEach(user => {
                const badgeHtml = user.rol === 'admin' 
                    ? `<span class="badge badge-admin">ADMINISTRADOR</span>` 
                    : `<span class="badge badge-vendedor">VENDEDOR</span>`;

                tbody.innerHTML += `
                    <tr>
                        <td class="fw-bold">${user.id}</td>
                        <td>${user.nombre}</td>
                        <td><code>${user.usuario}</code></td>
                        <td>${badgeHtml}</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-action-edit me-1 px-3" onclick='abrirModalEditar(${JSON.stringify(user)})'>Editar</button>
                            <button class="btn btn-sm btn-action-delete px-3" onclick="eliminarUsuario(${user.id})">Eliminar</button>
                        </td>
                    </tr>
                `;
            });
        }
    } catch (e) {
        mostrarAlerta('Error al cargar la lista de usuarios.', 'danger');
    }
}

function abrirModalNuevo() {
    document.getElementById('modalTitle').textContent = 'Nuevo Usuario';
    document.getElementById('userId').value = '';
    document.getElementById('userNombre').value = '';
    document.getElementById('userUsuario').value = '';
    document.getElementById('userPassword').value = '';
    document.getElementById('userPassword').required = true;
    document.getElementById('userRol').value = 'vendedor';
    modalBs.show();
}

function abrirModalEditar(user) {
    document.getElementById('modalTitle').textContent = 'Editar Usuario';
    document.getElementById('userId').value = user.id;
    document.getElementById('userNombre').value = user.nombre;
    document.getElementById('userUsuario').value = user.usuario;
    document.getElementById('userPassword').value = '';
    document.getElementById('userPassword').required = false;
    document.getElementById('userRol').value = user.rol;
    modalBs.show();
}

function mostrarAlerta(msg, type) {
    const box = document.getElementById('alertBox');
    box.className = `alert alert-${type} shadow-sm`;
    box.textContent = msg;
    box.classList.remove('d-none');
    setTimeout(() => box.classList.add('d-none'), 3000);
}
</script>

</body>
</html>