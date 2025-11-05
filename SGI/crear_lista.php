<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = $_POST['nombre'];
    $stmt = $conn->prepare("INSERT INTO listas (nombre) VALUES (?)");
    $stmt->bind_param("s", $nombre);
    $stmt->execute();
    $stmt->close();
    header("Location: listas.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Nueva Lista</title>
</head>
<body>
    <h2>Crear Nueva Lista</h2>
    <form method="POST" action="crear_lista.php">
        <label>Nombre de la Lista:</label>
        <input type="text" name="nombre" required>
        <button type="submit">Crear</button>
    </form>
</body>
</html>
