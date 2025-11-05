<?php
session_start();
include("conexion.php");

$inventario_id = $_POST['inventario_id'] ?? null;

if (!$inventario_id) {
    header("Location: dashboard.php");
    exit();
}

if (!isset($_SESSION['seleccion'])) {
    $_SESSION['seleccion'] = [];
}

if (!in_array($inventario_id, $_SESSION['seleccion'])) {
    $_SESSION['seleccion'][] = $inventario_id;
}

header("Location: dashboard.php");
?>
