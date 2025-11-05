<?php
session_start();
include("conexion.php");

$id = $_GET['id'];
$stmt = $conn->prepare("DELETE FROM listas WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: listas.php");
?>
