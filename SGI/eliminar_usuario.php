<?php
session_start();
if (!isset($_SESSION['nombre']) || $_SESSION['nombre'] !== 'ADMIN.ESPEMOR') {
    header("Location: index.html");
    exit();
}

include("conexion.php");

if (!isset($_GET['dni'])) {
    echo "DNI no proporcionado.";
    exit();
}

$dni = $_GET['dni'];

// Verificar que no se borre al administrador
$sql_check = "SELECT nombre FROM usuarios WHERE dni='$dni'";
$res = $conn->query($sql_check);

if ($res->num_rows === 1) {
    $row = $res->fetch_assoc();
    if ($row['nombre'] === 'ADMIN.ESPEMOR') {
        echo "<script>alert('No puedes eliminar al usuario administrador.');window.location='usuarios.php';</script>";
        exit();
    }
}

// Eliminar usuario
$sql = "DELETE FROM usuarios WHERE dni='$dni'";
if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Usuario eliminado con éxito');window.location='usuarios.php';</script>";
} else {
    echo "Error al eliminar: " . $conn->error;
}
?>
