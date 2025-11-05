<?php
include("conexion.php");

$busqueda = isset($_GET['busqueda']) ? $_GET['busqueda'] : '';

// Realizamos la consulta para obtener los datos
$sql = "SELECT * FROM inventario WHERE 
            cuenta LIKE '%$busqueda%' OR 
            elemento LIKE '%$busqueda%' OR 
            detalles LIKE '%$busqueda%' OR 
            observaciones LIKE '%$busqueda%' OR 
            ubicacion LIKE '%$busqueda%'";

$result = $conn->query($sql);

// Configuración del archivo CSV
$filename = "inventario_" . time() . ".csv";
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="' . $filename . '"');

// Abrimos el archivo en modo de escritura
$output = fopen('php://output', 'w');

// Escribimos las cabeceras del archivo CSV
fputcsv($output, array('N° Cuenta', 'Elemento', 'Detalles', 'Observaciones', 'Ubicación', 'Imagen'));

// Verificamos si hay registros y los escribimos en el archivo CSV
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Creamos una fila con los datos de cada registro
        $data = array(
            $row['cuenta'],          // N° Cuenta
            $row['elemento'],        // Elemento
            $row['detalles'],        // Detalles
            $row['observaciones'],   // Observaciones
            $row['ubicacion'],       // Ubicación
            !empty($row['imagen']) ? $row['imagen'] : 'No disponible' // Imagen
        );

        // Escribimos la fila en el archivo CSV
        fputcsv($output, $data);
    }
}

fclose($output);
exit();
?>
