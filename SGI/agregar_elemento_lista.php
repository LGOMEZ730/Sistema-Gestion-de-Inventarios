<?php
session_start();
include("conexion.php");

if (!isset($_GET['id'])) {
    die("ID de inventario no especificado.");
}

$inventario_id = intval($_GET['id']);

// comprobar si hay listas disponibles
$result_listas = $conn->query("SELECT id, nombre FROM listas");

if ($result_listas->num_rows === 0) {
    echo "No hay listas disponibles. <a href='seleccion_elementos.php'>Volver</a>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Seleccionar Lista</title>
</head>
<body>
<h2>Seleccionar lista para añadir el elemento</h2>

<form method="POST" action="guardar_lista.php">
    <input type="hidden" name="inventario_id" value="<?= $inventario_id ?>">
    <label for="lista_id">Lista:</label>
    <select name="lista_id" required>
        <?php while ($row = $result_listas->fetch_assoc()): ?>
            <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['nombre']) ?></option>
        <?php endwhile; ?>
    </select>
    <button type="submit">Agregar a la Lista</button>
</form>

<p><a href="dashboard.php">Volver al Dashboard</a></p>
</body>
</html>
