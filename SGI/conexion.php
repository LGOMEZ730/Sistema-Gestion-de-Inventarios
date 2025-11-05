<?php
$host = "localhost";
$usuario = "root";
$contrasena = "";
$base_datos = "espmor_inventario";

$conn = new mysqli($host, $usuario, $contrasena, $base_datos);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

function registrar_historial($conn, $dni, $nombre, $apellido, $accion, $detalle) {
    $stmt = $conn->prepare("INSERT INTO historial (dni, nombre, apellido, accion, detalle, fecha_hora) VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("sssss", $dni, $nombre, $apellido, $accion, $detalle);
    $stmt->execute();
    $stmt->close();
}
?>
