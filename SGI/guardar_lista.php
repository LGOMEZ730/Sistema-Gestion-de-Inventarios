<?php
session_start();
if (!isset($_SESSION['nombre'])) {
    header("Location: index.html");
    exit();
}

include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre_lista = isset($_POST['nombre_lista']) ? trim($_POST['nombre_lista']) : '';
    $fecha_creacion = date('Y-m-d H:i:s');
    $items = isset($_POST['items']) ? $_POST['items'] : [];

    if (empty($nombre_lista)) {
        die("El nombre de la lista es obligatorio.");
    }

    if (empty($items)) {
        die("Debes seleccionar al menos un elemento.");
    }

    // Insertar en la tabla de listas
    $stmt_lista = $conn->prepare("INSERT INTO listas (nombre, fecha_creacion) VALUES (?, ?)");
    $stmt_lista->bind_param("ss", $nombre_lista, $fecha_creacion);
    $stmt_lista->execute();

    $id_lista = $stmt_lista->insert_id;

    // Insertar cada item en lista_items
    $stmt_item = $conn->prepare("INSERT INTO lista_items (lista_id, inventario_id) VALUES (?, ?)");
    foreach ($items as $id_item) {
        $stmt_item->bind_param("ii", $id_lista, $id_item);
        $stmt_item->execute();
    }

    // Redireccionar con éxito
    header("Location: seleccion_elementos.php?success=1");
    exit();
} else {
    echo "Acceso no permitido.";
}
?>
