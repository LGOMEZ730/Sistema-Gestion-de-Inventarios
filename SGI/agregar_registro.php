<?php
session_start();
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cuenta = $_POST["cuenta"];
    $elemento = $_POST["elemento"];
    $detalles = $_POST["detalles"];
    $estado = $_POST["estado"];
    $observaciones = $_POST["observaciones"];
    $ubicacion = $_POST["ubicacion"];

    $imagen = null;
    if (isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] == 0) {
        $imagen = addslashes(file_get_contents($_FILES["imagen"]["tmp_name"]));
    }

    $stmt = $conn->prepare("INSERT INTO inventario (cuenta, elemento, detalles, estado, observaciones, ubicacion, imagen) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $cuenta, $elemento, $detalles, $estado, $observaciones, $ubicacion, $imagen);
    $stmt->execute();
    $stmt->close();

    if (isset($_SESSION['dni'])) {
        registrar_historial(
            $conn,
            $_SESSION['dni'],
            $_SESSION['nombre'],
            $_SESSION['apellido'],
            'Agregar',
            "Se agregó el elemento: $elemento ($cuenta)"
        );
    }

    header("Location: dashboard.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SGI | AGREGAR REGISTRO</title>
    <a href="dashboard.php"><button>VOLVER</button></a>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <h2>Agregar Nuevo Registro</h2>
    <form action="agregar_registro.php" method="POST" enctype="multipart/form-data">
        <label>N° Cuenta:</label> <input type="text" name="cuenta" required><br>
        <label>Elemento:</label> <input type="text" name="elemento" required><br>
        <label>Detalles:</label> <input type="text" name="detalles" required><br>
        <label>Estado:</label> 
            <select name="estado" required>
            <option value="MUY BUENO">MUY BUENO</option>
            <option value="BUENO">BUENO</option>
            <option value="REGULAR">REGULAR</option>
            <option value="MALO">MALO</option>
            <option value="PROP. BAJA">PROP. BAJA</option>
        </select><br>
        <label>Observaciones:</label> <input type="text" name="observaciones"><br>
        <label>Ubicación:</label>
        <select name="ubicacion" required>
            <option value="ESPEMOR">ESPEMOR</option>
            <option value="SELOSAN">SELOSAN</option>
            <option value="SEPITRUNCA">SEPITRUNCA</option>
            <option value="SEIGOYEN">SEIGOYEN</option>
            <option value="GRUPABALO">GRUPABALO</option>
            <option value="GRULAPUEY">GRULAPUEY</option>
            <option value="GRUBELLO">GRUBELLO</option>
            <option value="PAINRIJEIN">PAINRIJEIN</option>
            <option value="DEPOSITOE39">DEPÓSITO ESPEMOR</option>
        </select><br>
        <label>Imagen:</label> <input type="file" name="imagen" accept="image/*"><br>
        <button type="submit">Agregar</button>
    </form>
    <br>

</body>



<footer style="background-color:rgb(1, 37, 1); color: white; text-align: center; padding: 10px; font-size: 12px; position: fixed; bottom: 0; width: 100%;">
    DESARROLLADO POR: CABO GOMEZ LUCA - ESCUADRÓN 39 - G.N.A.
</footer>

</body>
</html>
