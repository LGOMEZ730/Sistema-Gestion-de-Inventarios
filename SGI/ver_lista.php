<?php
session_start();
if (!isset($_SESSION['nombre'])) {
    header("Location: index.html");
    exit();
}

include("conexion.php");

if (!isset($_GET['id'])) {
    echo "ID de lista no especificado.";
    exit();
}

$id_lista = intval($_GET['id']);

// Obtener la información de la lista
$sql_lista = "SELECT * FROM listas WHERE id = $id_lista";
$result_lista = $conn->query($sql_lista);

if ($result_lista->num_rows === 0) {
    echo "Lista no encontrada.";
    exit();
}

$lista = $result_lista->fetch_assoc();

// Obtener los elementos de la lista
$sql_items = "SELECT inventario.cuenta, inventario.elemento, inventario.detalles, inventario.estado, inventario.observaciones, inventario.ubicacion 
              FROM lista_items 
              JOIN inventario ON lista_items.inventario_id = inventario.id 
              WHERE lista_items.lista_id = $id_lista";
$result_items = $conn->query($sql_items);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    
    <meta charset="UTF-8">
    <title>Ver Lista - <?php echo htmlspecialchars($lista['nombre']); ?></title>
    
    <link rel="stylesheet" href="css/styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h2 {
            color: #004d00;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 15px;
        }
        table th, table td {
            border: 1px solid #666;
            padding: 10px;
            text-align: left;
        }
        table th {
            background-color: #e0f0e0;
        }
        .volver-btn {
            background-color: #004d00;
            color: white;
            padding: 10px 15px;
            border: none;
            text-decoration: none;
            display: inline-block;
            margin-top: 15px;
            cursor: pointer;
        }
        .volver-btn:hover {
            background-color: #003300;
        }
    </style>
    
</head>

<body>

<h2>Lista: <?php echo htmlspecialchars($lista['nombre']); ?></h2>
<div style="margin: 20px 0; text-align: center;">
    <button onclick="window.print()">🖨️ Imprimir</button>
    <button onclick="generarPDF()">📄 Guardar como PDF</button>
    <form action="exportar_excel.php" method="POST" style="display:inline;">
        <input type="hidden" name="id_lista" value="<?php echo $id_lista; ?>">
        <button type="submit">📊 Exportar a Excel</button>
    </form>
</div>

<p><strong>Fecha de creación:</strong> <?php echo htmlspecialchars($lista['fecha_creacion']); ?></p>

<?php if ($result_items->num_rows > 0): ?>
<table>
    <tr>
        <th>N° Cuenta</th>
        <th>Elemento</th>
        <th>Detalles</th>
        <th>Estado</th>
        <th>Observaciones</th>
        <th>Ubicación</th>
    </tr>
    <?php while ($row = $result_items->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['cuenta']); ?></td>
            <td><?php echo htmlspecialchars($row['elemento']); ?></td>
            <td><?php echo htmlspecialchars($row['detalles']); ?></td>
            <td><?php echo htmlspecialchars($row['estado']); ?></td>
            <td><?php echo htmlspecialchars($row['observaciones']); ?></td>
            <td><?php echo htmlspecialchars($row['ubicacion']); ?></td>
        </tr>
    <?php endwhile; ?>
</table>
<?php else: ?>
    <p>No hay elementos en esta lista.</p>
<?php endif; ?>

<a href="seleccion_elementos.php" class="volver-btn">← Volver</a>

</body>
</html>
