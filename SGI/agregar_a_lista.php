<?php
session_start();
include("conexion.php");

$lista_id = $_POST['lista_id'];
$nuevo_item = $_POST['nuevo_item'];

$stmt = $conn->prepare("INSERT INTO lista_elementos (lista_id, inventario_id) VALUES (?, ?)");
$stmt->bind_param("ii", $lista_id, $nuevo_item);
$stmt->execute();

header("Location: ver_lista.php?id=$lista_id");
?>
