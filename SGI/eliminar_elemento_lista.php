<?php
include 'conexion.php';

$lista_id = $_GET['lista_id'];
$inventario_id = $_GET['inventario_id'];

$stmt = $conn->prepare("DELETE FROM lista_elementos WHERE lista_id = ? AND inventario_id = ?");
$stmt->bind_param("ii", $lista_id, $inventario_id);
$stmt->execute();
$stmt->close();

header("Location: ver_lista.php?id=$lista_id");
exit();
?>
