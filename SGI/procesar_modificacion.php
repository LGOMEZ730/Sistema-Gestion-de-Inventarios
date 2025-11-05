<?php
include("conexion.php");
session_start();

if (!isset($_SESSION['nombre'])) {
    header("Location: index.html");
    exit();
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {
    $id = $_POST['id'];
    $cuenta = $_POST['cuenta'];
    $elemento = $_POST['elemento'];
    $detalles = $_POST['detalles'];
    $observaciones = $_POST['observaciones'];
    $ubicacion = $_POST['ubicacion']; // Nueva ubicación

    $stmt = $conn->prepare("UPDATE inventario SET cuenta=?, elemento=?, detalles=?, observaciones=?, ubicacion=? WHERE id=?");
    $stmt->bind_param("sssssi", $cuenta, $elemento, $detalles, $observaciones, $ubicacion, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Registro modificado correctamente.'); window.location.href='dashboard.php';</script>";
    } else {
        echo "<script>alert('Error al modificar el registro.'); window.history.back();</script>";
    }

    $stmt->close();
}

else {
    echo "<script>alert('Acceso no autorizado.'); window.history.back();</script>";
}

$conn->close();
?>
