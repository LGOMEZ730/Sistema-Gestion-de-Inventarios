<?php
session_start();
if (!isset($_SESSION['nombre'])) {
    header("Location: index.html");
    exit;
}

include("conexion.php");

$id_lista = 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_lista = intval($_POST['id_lista'] ?? 0);
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id_lista = intval($_GET['id'] ?? 0);
}

if ($id_lista > 0) {
    // Eliminar primero los elementos asociados
    $conn->query("DELETE FROM lista_elementos WHERE lista_id = $id_lista");

    // Luego eliminar la lista principal
    $conn->query("DELETE FROM listas WHERE id = $id_lista");
}

// Redirigir de vuelta a listas.php
header("Location: listas.php");
exit;
?>
