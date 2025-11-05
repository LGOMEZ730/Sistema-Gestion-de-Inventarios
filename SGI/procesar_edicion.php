<?php
include("conexion.php");

$id = $_POST['id'];
$elemento = $_POST['elemento'];
$especificaciones = $_POST['especificaciones'];
$detalles = $_POST['detalles'];
$observaciones = $_POST['observaciones'];

$sql = "UPDATE inventario SET elemento='$elemento', especificaciones='$especificaciones', detalles='$detalles', observaciones='$observaciones' WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    echo "Registro actualizado correctamente.";
} else {
    echo "Error al actualizar: " . $conn->error;
}

$conn->close();
?>
