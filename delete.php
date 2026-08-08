<?php
// Activar reporte de errores para depuración
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'conexion.php';

// Limpiar resultados pendientes de la conexión MySQL
while ($conn->more_results() && $conn->next_result()) { $conn->use_result(); }

// 1. PROCESAR LA ELIMINACIÓN VÍA POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_venta = intval($_POST['venta_id']);

    // Llamada al procedimiento almacenado sp_ventas_delete
    $stmt = $conn->prepare("CALL sp_ventas_delete(?)");
    
    if ($stmt) {
        // Enviamos el entero $id_venta como único parámetro al procedimiento
        $stmt->bind_param("i", $id_venta);
        
        if ($stmt->execute()) {
            $stmt->close();
            $conn->close();
            header("Location: index.php?eliminado=1");
            exit();
        } else {
            die("Error en MySQL al ejecutar sp_ventas_delete: " . $stmt->error);
        }
    } else {
        die("Error en la preparación de la consulta: " . $conn->error);
    }
}

// 2. CAPTURAR DATOS DE LA VENTA A ELIMINAR (GET)
$delete_id       = $_GET['id'] ?? '';
$delete_cliente  = $_GET['cliente'] ?? '';
$delete_producto = $_GET['producto'] ?? '';
$delete_cantidad = $_GET['cantidad'] ?? '';

// Si no hay ID en la URL, redirigir al index
if (empty($delete_id)) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Venta - Taller</title>
    <style>
        :root {
            --verde-menta: #2eC4b6;
            --negro-principal: #111111;
            --negro-suave: #222222;
            --blanco: #ffffff;
            --gris-fondo: #f4f7f6;
            --rojo-eliminar: #e63946;
            --rojo-eliminar-hover: #c1121f;
            --rojo-fondo-suave: #fef2f2;
            --rojo-borde-suave: #fecaca;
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
            max-width: 500px; 
            margin: 40px auto; 
            background: var(--blanco); 
            padding: 25px; 
            border-radius: 12px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); 
            border: 1px solid #e2e8f0;
            border-top: 5px solid var(--rojo-eliminar); 
        }

        h2 { 
            text-align: center; 
            color: var(--rojo-eliminar); 
            font-weight: 800;
            margin-top: 0;
        }

        .details { 
            background: var(--rojo-fondo-suave); 
            padding: 15px; 
            border-radius: 8px; 
            margin-bottom: 20px; 
            border: 1px solid var(--rojo-borde-suave); 
        }

        .details p { 
            margin: 8px 0; 
            font-size: 15px; 
            color: var(--negro-suave); 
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

        .btn-eliminar { 
            background-color: var(--rojo-eliminar); 
        }

        .btn-eliminar:hover { 
            background-color: var(--rojo-eliminar-hover); 
        }

        .btn-cancelar { 
            background-color: var(--gris-cancelar); 
            margin-left: 10px; 
        }

        .btn-cancelar:hover { 
            background-color: var(--gris-cancelar-hover); 
        }

        .actions { 
            text-align: center; 
            margin-top: 20px; 
        }
    </style>
</head>
<body>

<div class="container">
    <h2>¿Confirmar Eliminación?</h2>
    <p style="text-align: center;">Esta acción no se puede deshacer. Vas a borrar el siguiente registro:</p>

    <div class="details">
        <p><strong>ID Venta:</strong> #<?php echo htmlspecialchars($delete_id); ?></p>
        <p><strong>Cliente:</strong> <?php echo htmlspecialchars($delete_cliente); ?></p>
        <p><strong>Producto:</strong> <?php echo htmlspecialchars($delete_producto); ?></p>
        <p><strong>Cantidad:</strong> <?php echo htmlspecialchars($delete_cantidad); ?></p>
    </div>

    <form action="delete.php" method="POST" class="actions">
        <input type="hidden" name="venta_id" value="<?php echo htmlspecialchars($delete_id); ?>">
        
        <button type="submit" class="btn btn-eliminar">Eliminar Definitivamente</button>
        <a href="index.php" class="btn btn-cancelar">Cancelar</a>
    </form>
</div>

</body>
</html>
<?php $conn->close(); ?>