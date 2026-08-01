<?php
require_once 'conexion.php';

$mensaje = "";
$tipo_mensaje = "";

// 1. Procesar la actualización cuando se envía el formulario por POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_venta    = intval($_POST['venta_id']);
    $cliente_id  = intval($_POST['cliente_id']);
    $producto_id = intval($_POST['producto_id']);
    $cantidad    = intval($_POST['cantidad']);
    $fecha_venta = $_POST['fecha_venta'];

    // Llamada al procedimiento almacenado
    $stmt = $conn->prepare("CALL sp_Update_ventas(?, ?, ?, ?, ?)");
    
    if ($stmt) {
        // Orden: id_venta, id_cliente, id_producto, cantidad, fecha_venta
        $stmt->bind_param("iiiis", $id_venta, $cliente_id, $producto_id, $cantidad, $fecha_venta);
        
        if ($stmt->execute()) {
            header("Location: index.php?exito=1");
            exit();
        } else {
            die("Error de MySQL: " . $stmt->error);
        }
        
        $stmt->close();
        while ($conn->more_results() && $conn->next_result()) { $conn->use_result(); }
    } else {
        die("Error en el prepare: " . $conn->error);
    }
}

// 2. Capturar los datos enviados por GET desde el index
$edit_id       = $_GET['editar_id'] ?? '';
$edit_cliente  = $_GET['cliente_id'] ?? '';  // Recibe el ID numérico
$edit_producto = $_GET['producto_id'] ?? ''; // Recibe el ID numérico
$edit_cantidad = $_GET['cantidad'] ?? '';
$edit_fecha    = $_GET['fecha'] ?? date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Venta - Taller</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f8f9fa; margin: 20px; }
        .container { max-width: 600px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 5px; }
        .form-group input { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn { padding: 8px 15px; border: none; border-radius: 4px; cursor: pointer; color: white; font-weight: bold; text-decoration: none; display: inline-block; }
        .btn-editar { background-color: #ffc107; color: #000; }
        .btn-cancelar { background-color: #6c757d; }
    </style>
</head>
<body>

<div class="container">
    <h2>Modificar Venta #<?php echo htmlspecialchars($edit_id); ?></h2>

    <form action="update.php" method="POST">
        <input type="hidden" name="venta_id" value="<?php echo htmlspecialchars($edit_id); ?>">

        <div class="form-group">
            <label>ID Cliente:</label>
            <input type="number" name="cliente_id" value="<?php echo htmlspecialchars($edit_cliente); ?>" required>
        </div>
        
        <div class="form-group">
            <label>ID Producto:</label>
            <input type="number" name="producto_id" value="<?php echo htmlspecialchars($edit_producto); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Cantidad:</label>
            <input type="number" name="cantidad" min="1" value="<?php echo htmlspecialchars($edit_cantidad); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Fecha de Venta:</label>
            <input type="date" name="fecha_venta" value="<?php echo htmlspecialchars($edit_fecha); ?>" required>
        </div>

        <button type="submit" class="btn btn-editar">Actualizar Cambios</button>
        <a href="index.php" class="btn btn-cancelar">Cancelar</a>
    </form>
</div>

</body>
</html>
<?php $conn->close(); ?>