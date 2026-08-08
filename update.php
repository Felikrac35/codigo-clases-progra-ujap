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
        :root {
            --verde-menta: #2eC4b6;
            --verde-menta-hover: #22a397;
            --negro-principal: #111111;
            --negro-suave: #222222;
            --blanco: #ffffff;
            --gris-fondo: #f4f7f6;
            --amarillo-editar: #d97706;
            --amarillo-editar-hover: #b45309;
            --gris-cancelar: #6b7280;
            --gris-cancelar-hover: #4b5563;
        }

        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background-color: var(--gris-fondo); 
            color: var(--negro-principal); 
            margin: 20px; 
        }

        .container { 
            max-width: 600px; 
            margin: 40px auto; 
            background: var(--blanco); 
            padding: 25px; 
            border-radius: 12px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); 
            border: 1px solid #e2e8f0;
            border-top: 5px solid var(--amarillo-editar);
        }

        h2 { 
            text-align: center; 
            color: var(--negro-principal); 
            font-weight: 800;
            margin-top: 0;
            margin-bottom: 20px;
        }

        .form-group { 
            margin-bottom: 15px; 
        }

        .form-group label { 
            display: block; 
            font-weight: bold; 
            margin-bottom: 5px; 
            color: var(--negro-suave);
            font-size: 14px;
        }

        .form-group input { 
            width: 100%; 
            padding: 10px; 
            border: 1.5px solid #d1d5db; 
            border-radius: 6px; 
            box-sizing: border-box; 
            outline: none;
            transition: border-color 0.2s ease;
        }

        .form-group input:focus {
            border-color: var(--verde-menta);
            box-shadow: 0 0 0 3px rgba(46, 196, 182, 0.2);
        }

        .btn { 
            padding: 10px 18px; 
            border: none; 
            border-radius: 6px; 
            cursor: pointer; 
            color: var(--blanco); 
            font-weight: 700; 
            text-decoration: none; 
            display: inline-block; 
            font-size: 14px;
            transition: all 0.2s ease;
        }

        .btn-editar { 
            background-color: var(--amarillo-editar); 
            color: var(--blanco); 
        }

        .btn-editar:hover {
            background-color: var(--amarillo-editar-hover);
        }

        .btn-cancelar { 
            background-color: var(--gris-cancelar); 
            margin-left: 8px;
        }

        .btn-cancelar:hover {
            background-color: var(--gris-cancelar-hover);
        }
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