<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}
// Activar reporte de errores
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'conexion.php';

// Limpiar resultados pendientes de la conexión MySQL
while ($conn->more_results() && $conn->next_result()) { $conn->use_result(); }

$mensaje = "";
$tipo_mensaje = "";

// 1. NOTIFICACIONES DE ÉXITO (al volver de update.php o delete.php)
if (isset($_GET['exito'])) {
    $mensaje = "Venta actualizada exitosamente.";
    $tipo_mensaje = "exito";
}
if (isset($_GET['eliminado'])) {
    $mensaje = "Venta eliminada exitosamente.";
    $tipo_mensaje = "exito";
}

// 2. PROCESAR CREACIÓN DE VENTA (Inserción directa)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'crear') {
        $cliente_id  = intval($_POST['cliente_id']);
        $producto_id = intval($_POST['producto_id']);
        $cantidad    = intval($_POST['cantidad']);
        $fecha_venta = trim($_POST['fecha_venta']);

        // Hacemos el INSERT directamente a la tabla ventas
        $stmt = $conn->prepare("INSERT INTO ventas (Cliente_id, Producto_id, cantidad, fecha_venta) VALUES (?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("iiis", $cliente_id, $producto_id, $cantidad, $fecha_venta);
            
            if ($stmt->execute()) {
                header("Location: index.php?creado=1");
                exit();
            } else {
                $mensaje = "Error en el INSERT: " . $stmt->error;
                $tipo_mensaje = "error";
            }
            $stmt->close();
        } else {
            $mensaje = "Error en la preparación: " . $conn->error;
            $tipo_mensaje = "error";
        }
    }
}

// 3. CONSULTAR HISTORIAL
$result = $conn->query("CALL sp_HistorialVentas()");
if (!$result) {
    die("Error en la consulta sp_HistorialVentas: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Ventas</title>
    <style>
        :root {
            --verde-menta: #2eC4b6;
            --verde-menta-hover: #22a397;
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
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background-color: var(--gris-fondo); 
            color: var(--negro-principal); 
            margin: 20px; 
        }

        .container { 
            max-width: 1100px; 
            margin: auto; 
            background: var(--blanco); 
            padding: 25px; 
            border-radius: 12px; 
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); 
        }

        h2 { 
            text-align: center; 
            color: var(--negro-principal); 
            font-weight: 800;
            margin-bottom: 20px;
        }
        
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
            border-radius: 8px;
            overflow: hidden;
        }

        th, td { 
            border: 1px solid #e2e8f0; 
            text-align: center; 
            padding: 12px; 
        }

        th { 
            background-color: var(--negro-principal); 
            color: var(--blanco); 
            font-weight: 700;
        }

        tr:nth-child(even) { 
            background-color: #f8fafc; 
        }

        tr:hover {
            background-color: #f1f5f9;
        }
        
        .card-form { 
            background: #fafafa; 
            padding: 20px; 
            border-radius: 8px; 
            margin-bottom: 25px; 
            border: 1px solid #e2e8f0; 
        }

        .card-form h3 {
            margin-top: 0;
            color: var(--negro-principal);
            font-weight: 700;
            margin-bottom: 15px;
        }

        .form-group { 
            display: inline-block; 
            margin-right: 12px; 
            margin-bottom: 12px; 
        }

        .form-group label { 
            display: block; 
            font-size: 13px; 
            font-weight: bold; 
            margin-bottom: 5px; 
            color: var(--negro-suave);
        }

        .form-group input { 
            padding: 8px 10px; 
            border: 1.5px solid #d1d5db; 
            border-radius: 6px; 
            outline: none;
            transition: border-color 0.2s ease;
        }

        .form-group input:focus {
            border-color: var(--verde-menta);
            box-shadow: 0 0 0 3px rgba(46, 196, 182, 0.2);
        }
        
        .btn { 
            padding: 8px 14px; 
            border: none; 
            border-radius: 6px; 
            cursor: pointer; 
            color: var(--blanco); 
            font-weight: 700; 
            text-decoration: none; 
            display: inline-block; 
            font-size: 13px; 
            transition: all 0.2s ease;
        }

        .btn-crear { 
            background-color: var(--verde-menta); 
            color: var(--negro-principal);
        }

        .btn-crear:hover {
            background-color: var(--verde-menta-hover);
            color: var(--blanco);
        }

        .btn-editar { 
            background-color: var(--amarillo-editar); 
            color: var(--blanco); 
        }

        .btn-editar:hover {
            background-color: var(--amarillo-editar-hover);
            color: var(--blanco);
        }

        .btn-eliminar { 
            background-color: var(--rojo-eliminar); 
            color: var(--blanco); 
        }

        .btn-eliminar:hover {
            background-color: var(--rojo-eliminar-hover);
            color: var(--blanco);
        }

        .alert { 
            padding: 12px; 
            margin-bottom: 20px; 
            border-radius: 6px; 
            text-align: center; 
            font-weight: 600;
        }

        .alert-exito { 
            background-color: #d1e7dd; 
            color: #0f5132; 
            border: 1px solid #badbcc; 
        }

        .alert-error { 
            background-color: #f8d7da; 
            color: #721c24; 
            border: 1px solid #f5c6cb; 
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Gestión de Ventas</h2>

    <?php if (!empty($mensaje)): ?>
        <div class="alert alert-<?php echo $tipo_mensaje; ?>">
            <?php echo htmlspecialchars($mensaje); ?>
        </div>
    <?php endif; ?>

    <div class="card-form">
        <h3>Registrar Nueva Venta</h3>
        
        <form action="" method="POST">
            <input type="hidden" name="accion" value="crear">

            <div class="form-group">
                <label>ID Cliente:</label>
                <input type="number" name="cliente_id" required placeholder="Ej: 1">
            </div>
            <div class="form-group">
                <label>ID Producto:</label>
                <input type="number" name="producto_id" required placeholder="Ej: 5">
            </div>
            <div class="form-group">
                <label>Cantidad:</label>
                <input type="number" name="cantidad" min="1" value="1" required>
            </div>
            <div class="form-group">
                <label>Fecha de Venta:</label>
                <input type="date" name="fecha_venta" value="<?php echo date('Y-m-d'); ?>" required>
            </div>

            <button type="submit" class="btn btn-crear">Guardar Venta</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID Venta</th>
                <th>Cliente</th>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio Unit.</th>
                <th>Total</th>
                <th>Fecha</th>
                <th>Editar</th>
                <th>Eliminar</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($venta = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($venta['venta_id']); ?></td>
                        <td><?php echo htmlspecialchars($venta['Nombre_Cliente']); ?></td>
                        <td><?php echo htmlspecialchars($venta['Producto']); ?></td>
                        <td><?php echo htmlspecialchars($venta['Cantidad']); ?></td>
                        <td>$<?php echo htmlspecialchars(number_format($venta['Precio_Unitario'], 2)); ?></td>
                        <td>$<?php echo htmlspecialchars(number_format($venta['Total_Pagar'], 2)); ?></td>
                        <td><?php echo htmlspecialchars($venta['Fecha']); ?></td>
                        
                        <td>
                            <a href="update.php?editar_id=<?php echo $venta['venta_id']; ?>&cliente_id=<?php echo $venta['cliente_id'] ?? ''; ?>&producto_id=<?php echo $venta['producto_id'] ?? ''; ?>&cantidad=<?php echo $venta['Cantidad']; ?>&fecha=<?php echo $venta['Fecha']; ?>" 
                               class="btn btn-editar">
                                Editar
                            </a>
                        </td>

                        <td>
                            <a href="delete.php?id=<?php echo $venta['venta_id']; ?>&cliente=<?php echo urlencode($venta['Nombre_Cliente']); ?>&producto=<?php echo urlencode($venta['Producto']); ?>&cantidad=<?php echo $venta['Cantidad']; ?>" 
                               class="btn btn-eliminar">
                                Eliminar
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="9" style="text-align: center;">No se encontraron registros de ventas.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>

<?php
if ($result) { $result->free(); }
$conn->close();
?>