<?php
session_start();
include("conexion.php");

$lista_id = $_GET['lista_id'];
$item_id = $_GET['item_id'];

$stmt = $conn->prepare("DELETE FROM lista_elementos WHERE lista_id = ? AND inventario_id = ?");
$stmt->bind_param("ii", $lista_id, $item_id);
$stmt->execute();

header("Location: ver_lista.php?id=$lista_id");
?>
