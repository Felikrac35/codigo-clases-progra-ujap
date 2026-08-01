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
        body { font-family: Arial, sans-serif; background-color: #f8f9fa; margin: 20px; }
        .container { max-width: 1100px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; text-align: center; padding: 10px; }
        th { background-color: #007bff; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        
        .card-form { background: #f4f4f4; padding: 15px; border-radius: 6px; margin-bottom: 20px; border: 1px solid #ccc; }
        .form-group { display: inline-block; margin-right: 10px; margin-bottom: 10px; }
        .form-group label { display: block; font-size: 12px; font-weight: bold; margin-bottom: 3px; }
        .form-group input { padding: 6px; border: 1px solid #ccc; border-radius: 4px; }
        
        .btn { padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; color: white; font-weight: bold; text-decoration: none; display: inline-block; font-size: 13px; }
        .btn-crear { background-color: #28a745; }
        .btn-editar { background-color: #ffc107; color: #000; }
        .btn-eliminar { background-color: #dc3545; }

        .alert { padding: 10px; margin-bottom: 15px; border-radius: 4px; text-align: center; }
        .alert-exito { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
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