<?php
// Incluir el archivo de conexión
require_once 'conexion.php';

// --- 1. PROCESAMIENTO DE ACCIONES (CUD) ---

// AÑADIR VENTA
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'guardar_nuevo') {
    $cliente_id  = $_POST['cliente_id'];
    $producto_id = $_POST['producto_id'];
    $cantidad    = $_POST['cantidad'];
    $fecha_venta = $_POST['fecha_venta'];

    $stmt = $conn->prepare("INSERT INTO ventas (Cliente_id, Producto_id, cantidad, fecha_venta) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiis", $cliente_id, $producto_id, $cantidad, $fecha_venta);
    $stmt->execute();
    $stmt->close();

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// EDITAR VENTA
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'guardar_edicion') {
    $id          = $_POST['venta_id'];
    $cliente_id  = $_POST['cliente_id'];
    $producto_id = $_POST['producto_id'];
    $cantidad    = $_POST['cantidad'];
    $fecha_venta = $_POST['fecha_venta'];

    $stmt = $conn->prepare("UPDATE ventas SET Cliente_id = ?, Producto_id = ?, cantidad = ?, fecha_venta = ? WHERE venta_id = ?");
    $stmt->bind_param("iiisi", $cliente_id, $producto_id, $cantidad, $fecha_venta, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ELIMINAR VENTA
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];

    $stmt = $conn->prepare("DELETE FROM ventas WHERE venta_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// --- 2. CONSULTAR HISTORIAL ---

// Limpiar cualquier resultado remanente de la conexión
while ($conn->more_results() && $conn->next_result()) {
    if ($result_extra = $conn->store_result()) {
        $result_extra->free();
    }
}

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
table { width: 85%; border-collapse: collapse; margin: 20px auto; font-family: Arial, sans-serif; }
th, td { border: 1px solid #dddddd; text-align: left; padding: 8px; }
th { background-color: #f4f4f4; }
tr:nth-child(even) { background-color: #f9f9f9; }

/* Estilos de botones */
.btn { padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; color: #fff; font-weight: bold; text-decoration: none; display: inline-block; }
.btn-add { background-color: #28a745; margin-bottom: 10px; }
.btn-edit { background-color: #ffc107; color: #333; }
.btn-delete { background-color: #dc3545; }
.btn-cancel { background-color: #6c757d; }

.top-bar { width: 85%; margin: 10px auto; text-align: right; }

/* Modal / Formulario */
.modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); justify-content: center; align-items: center; }
.modal-content { background: #fff; padding: 20px; border-radius: 8px; width: 350px; font-family: Arial, sans-serif; }
.modal-content label { display: block; margin-top: 10px; font-size: 14px; }
.modal-content input { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
.modal-actions { margin-top: 15px; text-align: right; }
</style>
</head>
<body>

<h2 style="text-align: center;">Reporte General de Ventas (Vía Stored Procedure con MySQLi)</h2>

<!-- BOTÓN AÑADIR -->
<div class="top-bar">
    <button class="btn btn-add" onclick="abrirModalCrear()">+ Añadir Venta</button>
</div>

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
<th>Acciones</th>
</tr>
</thead>
<tbody>
<?php if ($result->num_rows > 0): ?>
<?php while ($venta = $result->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($venta['venta_id']) ?></td>
<td><?= htmlspecialchars($venta['Nombre_Cliente']) ?></td>
<td><?= htmlspecialchars($venta['Producto']) ?></td>
<td><?= htmlspecialchars($venta['Cantidad'] ?? $venta['cantidad']) ?></td>
<td>$<?= htmlspecialchars(number_format($venta['Precio_Unitario'], 2)) ?></td>
<td>$<?= htmlspecialchars(number_format($venta['Total_Pagar'], 2)) ?></td>
<td><?= htmlspecialchars($venta['Fecha'] ?? $venta['fecha_venta']) ?></td>
<td>
    <!-- BOTÓN EDITAR -->
    <button class="btn btn-edit" onclick='abrirModalEditar(<?= json_encode($venta) ?>)'>Editar</button>

    <!-- BOTÓN ELIMINAR -->
    <a href="?eliminar=<?= $venta['venta_id'] ?>" class="btn btn-delete" onclick="return confirm('¿Confirmas eliminar este registro?')">Eliminar</a>
</td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
<td colspan="8" style="text-align: center;">No se encontraron registros de ventas.</td>
</tr>
<?php endif; ?>
</tbody>
</table>

<!-- MODAL PARA CREAR / EDITAR -->
<div id="modalForm" class="modal">
    <div class="modal-content">
        <h3 id="modalTitle">Añadir Venta</h3>
        <form method="POST" action="">
            <input type="hidden" name="accion" id="formAccion" value="guardar_nuevo">
            <input type="hidden" name="venta_id" id="formId">

            <label>ID del Cliente:</label>
            <input type="number" name="cliente_id" id="formClienteId" required placeholder="Ej: 1">

            <label>ID del Producto:</label>
            <input type="number" name="producto_id" id="formProductoId" required placeholder="Ej: 5">

            <label>Cantidad:</label>
            <input type="number" name="cantidad" id="formCantidad" required>

            <label>Fecha de Venta:</label>
            <input type="date" name="fecha_venta" id="formFechaVenta" required>

            <div class="modal-actions">
                <button type="button" class="btn btn-cancel" onclick="cerrarModal()">Cancelar</button>
                <button type="submit" class="btn btn-add">Guardar</button>
            </div>
        </form>
    </div>
</div>

<script>
function abrirModalCrear() {
    document.getElementById('modalTitle').innerText = 'Añadir Venta';
    document.getElementById('formAccion').value = 'guardar_nuevo';
    document.getElementById('formId').value = '';
    document.getElementById('formClienteId').value = '';
    document.getElementById('formProductoId').value = '';
    document.getElementById('formCantidad').value = '';
    document.getElementById('formFechaVenta').value = new Date().toISOString().split('T')[0];
    document.getElementById('modalForm').style.display = 'flex';
}

function abrirModalEditar(datos) {
    document.getElementById('modalTitle').innerText = 'Editar Venta';
    document.getElementById('formAccion').value = 'guardar_edicion';
    document.getElementById('formId').value = datos.venta_id;
    // Pasa los IDs numéricos correspondientes que vienen en la consulta
    document.getElementById('formClienteId').value = datos.Cliente_id || datos.cliente_id || '';
    document.getElementById('formProductoId').value = datos.Producto_id || datos.producto_id || '';
    document.getElementById('formCantidad').value = datos.Cantidad || datos.cantidad || '';
    document.getElementById('formFechaVenta').value = datos.Fecha || datos.fecha_venta || '';
    document.getElementById('modalForm').style.display = 'flex';
}

function cerrarModal() {
    document.getElementById('modalForm').style.display = 'none';
}
</script>

</body>
</html>

<?php
// Liberar resultado y cerrar
$result->free();

while ($conn->more_results() && $conn->next_result()) {
    if ($result_extra = $conn->store_result()) {
        $result_extra->free();
    }
}

$conn->close();
?>