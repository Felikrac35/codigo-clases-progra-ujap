<?php
// Incluir el archivo de conexión
require_once 'conexion.php';

// Ejecutar la llamada al procedimiento almacenado
$sql = "CALL sp_HistorialVentas()";
$result = $conn->query($sql);

if (!$result) {
    die("Error al ejecutar el procedimiento: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial de Ventas (MySQLi)</title>
    <style>
        table { width: 80%; border-collapse: collapse; margin: 20px auto; font-family: Arial, sans-serif; }
        th, td { border: 1px solid #dddddd; text-align: left; padding: 8px; }
        th { background-color: #f4f4f4; }
        tr:nth-child(even) { background-color: #f9f9f9; }
    </style>
</head>
<body>

    <h2 style="text-align: center;">Reporte General de Ventas (Vía Stored Procedure con MySQLi)</h2>

    <table>
        <thead>
            <tr>
                <th>ID Venta</th>
                <th>Cliente</th>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio Unitario</th>
                <th>Total a Pagar</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($venta = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($venta['venta_id']) ?></td>
                        <td><?= htmlspecialchars($venta['Nombre_Cliente']) ?></td>
                        <td><?= htmlspecialchars($venta['Producto']) ?></td>
                        <td><?= htmlspecialchars($venta['Cantidad']) ?></td>
                        <td>$<?= htmlspecialchars(number_format($venta['Precio_Unitario'], 2)) ?></td>
                        <td>$<?= htmlspecialchars(number_format($venta['Total_Pagar'], 2)) ?></td>
                        <td><?= htmlspecialchars($venta['Fecha']) ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="text-align: center;">No se encontraron registros de ventas.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>

<?php
// Buena práctica: liberar la memoria del resultado y cerrar la conexión al terminar
$result->free();
$conn->close();
?>