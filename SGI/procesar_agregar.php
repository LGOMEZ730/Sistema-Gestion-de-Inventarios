if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cuenta = $_POST['cuenta'];
    $elemento = $_POST['elemento'];
    $detalles = $_POST['detalles'];
    $observaciones = $_POST['observaciones'];
    $ubicacion = $_POST['ubicacion']; // Guardar la ubicación

    $stmt = $conn->prepare("INSERT INTO inventario (cuenta, elemento, detalles, observaciones, ubicacion) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $cuenta, $elemento, $detalles, $observaciones, $ubicacion);

    if ($stmt->execute()) {
        echo "<script>alert('Registro agregado correctamente.'); window.location.href='dashboard.php';</script>";
    } else {
        echo "<script>alert('Error al agregar el registro.'); window.history.back();</script>";
    }

    $stmt->close();
}
