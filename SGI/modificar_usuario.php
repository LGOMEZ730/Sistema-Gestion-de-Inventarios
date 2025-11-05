<?php
session_start();
if (!isset($_SESSION['nombre']) || $_SESSION['nombre'] !== 'ADMIN.ESPEMOR') {
    header("Location: index.html");
    exit();
}

include("conexion.php");

if (!isset($_GET['dni'])) {
    echo "DNI no especificado.";
    exit();
}

$dni = $_GET['dni'];

// Obtener datos actuales
$sql = "SELECT * FROM usuarios WHERE dni = '$dni'";
$result = $conn->query($sql);

if ($result->num_rows != 1) {
    echo "Usuario no encontrado.";
    exit();
}

$usuario = $result->fetch_assoc();

// Si se envió el formulario de actualización
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $tipo_usuario = $_POST['tipo_usuario'];

    $sql_update = "UPDATE usuarios 
                   SET nombre='$nombre', apellido='$apellido', tipo_usuario='$tipo_usuario'
                   WHERE dni='$dni'";

    if ($conn->query($sql_update) === TRUE) {
        header("Location: usuarios.php");
    } else {
        echo "Error al actualizar: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Usuario</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        body {
            background-color: #eaeaea;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 40%;
            margin: 50px auto;
            background-color: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #004d00;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .btn {
            margin-top: 20px;
            background-color: #004d00;
            color: white;
            padding: 10px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            width: 100%;
        }

        .btn:hover {
            background-color: #006600;
        }

        .volver {
            text-align: center;
            margin-top: 20px;
        }

        .volver a {
            color: #004d00;
            text-decoration: none;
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

<div class="container">
    <h2>Modificar Usuario</h2>
    <form method="post">
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" value="<?= $usuario['nombre'] ?>" required>

        <label for="apellido">Apellido:</label>
        <input type="text" name="apellido" value="<?= $usuario['apellido'] ?>" required>

        <label for="tipo_usuario">Tipo de Usuario:</label>
        <select name="tipo_usuario">
            <option value="privilegiado" <?= $usuario['tipo_usuario'] == 'privilegiado' ? 'selected' : '' ?>>Privilegiado</option>
            <option value="simple" <?= $usuario['tipo_usuario'] == 'simple' ? 'selected' : '' ?>>Simple</option>
        </select>

        <button class="btn" type="submit">Guardar Cambios</button>
    </form>

    <div class="volver">
        <a href="usuarios.php">Volver al listado</a>
    </div>
</div>

<footer>
    DESARROLLADO POR: CABO GOMEZ LUCA - ESCUADRÓN 39 - G.N.A.
</footer>

</body>
</html>
