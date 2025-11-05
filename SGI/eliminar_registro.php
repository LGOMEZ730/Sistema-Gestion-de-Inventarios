<?php
session_start();
include 'conexion.php';

if (!isset($_GET['id'])) {
    echo "ID no especificado.";
    exit();
}

$id = $_GET['id'];

// Obtener información del elemento antes de eliminar
$stmt = $conn->prepare("SELECT cuenta, elemento FROM inventario WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    echo "Registro no encontrado.";
    exit();
}

$registro = $resultado->fetch_assoc();
$cuenta = $registro['cuenta'];
$elemento = $registro['elemento'];
$stmt->close();

// Eliminar el registro
$stmt = $conn->prepare("DELETE FROM inventario WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

// Registrar en historial si el usuario está logueado
if (isset($_SESSION['dni']) && isset($_SESSION['nombre']) && isset($_SESSION['apellido'])) {
    registrar_historial(
        $conn,
        $_SESSION['dni'],
        $_SESSION['nombre'],
        $_SESSION['apellido'],
        'Eliminar',
        "Se eliminó el elemento: $elemento (Cuenta: $cuenta)"
    );
}

// Redirigir al dashboard con mensaje
header("Location: dashboard.php?mensaje=Registro+eliminado");
exit();
?>
