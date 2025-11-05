<?php
include("conexion.php");

if (!isset($_POST['id_lista'])) {
    die("ID de lista no proporcionado.");
}

$id_lista = intval($_POST['id_lista']);

// Encabezados para forzar descarga de Excel
header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=lista_$id_lista.xls");
header("Pragma: no-cache");
header("Expires: 0");

// BOM para UTF-8
echo "\xEF\xBB\xBF";

// Consultar los elementos de la lista
$sql = "SELECT inventario.*
        FROM inventario
        INNER JOIN lista_items ON inventario.id = lista_items.id_inventario
        WHERE lista_items.id_lista = $id_lista";

$result = $conn->query($sql);

// Encabezado de la tabla
echo "<table border='1'>";
echo "<tr>
        <th>N° Cuenta</th>
        <th>Elemento</th>
        <th>Detalles</th>
        <th>Estado</th>
        <th>Observaciones</th>
        <th>Ubicación</th>
      </tr>";

// Filas de datos
while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>".htmlspecialchars($row['cuenta'])."</td>
            <td>".htmlspecialchars($row['elemento'])."</td>
            <td>".htmlspecialchars($row['detalles'])."</td>
            <td>".htmlspecialchars($row['estado'])."</td>
            <td>".htmlspecialchars($row['observaciones'])."</td>
            <td>".htmlspecialchars($row['ubicacion'])."</td>
          </tr>";
}

echo "</table>";
?>
