<?php
session_start();
include 'conexion.php';

// Obtener el registro a modificar
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if (!isset($_GET['id'])) {
        echo "ID no especificado.";
        exit();
    }

    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM inventario WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 0) {
        echo "Registro no encontrado.";
        exit();
    }

    $registro = $resultado->fetch_assoc();
    $stmt->close();
}

// Procesar el formulario
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_POST["id"];
    $cuenta = $_POST["cuenta"];
    $elemento = $_POST["elemento"];
    $detalles = $_POST["detalles"];
    $estado = $_POST["estado"];
    $observaciones = $_POST["observaciones"];
    $ubicacion = $_POST["ubicacion"];

    if (isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] === 0) {
        $imagen = addslashes(file_get_contents($_FILES["imagen"]["tmp_name"]));
        $stmt = $conn->prepare("UPDATE inventario SET cuenta=?, elemento=?, detalles=?, estado=?, observaciones=?, ubicacion=?, imagen=? WHERE id=?");
        $stmt->bind_param("sssssssi", $cuenta, $elemento, $detalles, $estado, $observaciones, $ubicacion, $imagen, $id);
    } else {
        $stmt = $conn->prepare("UPDATE inventario SET cuenta=?, elemento=?, detalles=?, estado=?, observaciones=?, ubicacion=? WHERE id=?");
        $stmt->bind_param("ssssssi", $cuenta, $elemento, $detalles, $estado, $observaciones, $ubicacion, $id);
    }

    $stmt->execute();
    $stmt->close();

    if (isset($_SESSION['dni'])) {
        registrar_historial(
            $conn,
            $_SESSION['dni'],
            $_SESSION['nombre'],
            $_SESSION['apellido'],
            'Modificar',
            "Se modificó el elemento: $elemento (Cuenta: $cuenta)"
        );
    }

    header("Location: dashboard.php?mensaje=Registro+actualizado");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Registro</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eef1f5;
            margin: 0;
            padding: 0;
        }

        h2 {
            text-align: center;
            margin-top: 30px;
            color: #003300;
        }

        form {
            width: 500px;
            margin: 30px auto;
            padding: 25px;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }

        input[type="text"],
        select,
        input[type="file"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button[type="submit"] {
            background-color: #004d00;
            color: white;
            padding: 10px 15px;
            margin-top: 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
            font-weight: bold;
        }

        button[type="submit"]:hover {
            background-color: #006600;
        }

        .volver-btn {
            display: block;
            margin: 20px auto;
            background-color: #555;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 6px;
            text-align: center;
            text-decoration: none;
            width: 120px;
        }

        .volver-btn:hover {
            background-color: #333;
        }

        img {
            margin-top: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        footer {
            background-color: rgb(1, 37, 1);
            color: white;
            text-align: center;
            padding: 10px;
            font-size: 12px;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>
<body>



<h2>Modificar Registro</h2>

<form action="modificar_registro.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= htmlspecialchars($registro['id']) ?>">

    <label>N° Cuenta:</label>
    <input type="text" name="cuenta" value="<?= htmlspecialchars($registro['cuenta']) ?>" required>

    <label>Elemento:</label>
    <input type="text" name="elemento" value="<?= htmlspecialchars($registro['elemento']) ?>" required>

    <label>Detalles:</label>
    <input type="text" name="detalles" value="<?= htmlspecialchars($registro['detalles']) ?>">

    <label>Estado:</label>
    <input type="text" name="estado" value="<?= htmlspecialchars($registro['estado']) ?>">

    <label>Observaciones:</label>
    <input type="text" name="observaciones" value="<?= htmlspecialchars($registro['observaciones']) ?>">

    <label>Ubicación:</label>
    <select name="ubicacion" required>
        <?php
        $ubicaciones = ["ESPEMOR", "SELOSAN", "SEPITRUNCA", "SEIGOYEN", "GRUPABALO", "GRULAPUEY", "GRUBELLO", "PAINRIJEIN"];
        foreach ($ubicaciones as $ubic) {
            $selected = ($registro['ubicacion'] === $ubic) ? 'selected' : '';
            echo "<option value='$ubic' $selected>$ubic</option>";
        }
        ?>
    </select>

    <label>Imagen:</label>
    <input type="file" name="imagen" accept="image/*">
    <?php if (!empty($registro['imagen'])): ?>
        <img src="data:image/jpeg;base64,<?= base64_encode($registro['imagen']) ?>" width="100" height="100">
    <?php endif; ?>

    <button type="submit">ACTUALIZAR</button>
    <a href="dashboard.php" class="volver-btn">VOLVER</a>
</form>

<footer>
    DESARROLLADO POR: CABO GOMEZ LUCA - ESCUADRÓN 39 - G.N.A.
</footer>

</body>
</html>
