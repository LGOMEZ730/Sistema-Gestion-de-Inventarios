<?php
session_start();
include("conexion.php");

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Solo usuarios privilegiados
if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] !== 'privilegiado') {
    echo "Acceso denegado. Solo los usuarios privilegiados pueden registrar usuarios.";
    exit();
}

// Procesar formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $dni = $_POST["dni"];
    $nombre = $_POST["nombre"];
    $apellido = $_POST["apellido"];
    $email = $_POST["email"];
    $password = $_POST["contraseña"];
    $password_confirm = $_POST["password_confirm"];
    $tipo_usuario = $_POST["tipo_usuario"];

    if ($password !== $password_confirm) {
        echo "<script>alert('Las contraseñas no coinciden.'); window.location.href='registro.php';</script>";
        exit();
    }

    $check_sql = "SELECT * FROM usuarios WHERE dni = '$dni'";
    $result = $conn->query($check_sql);

    if ($result->num_rows > 0) {
        echo "<script>alert('El DNI ya está registrado.'); window.location.href='registro.php';</script>";
        exit();
    }

    $password_hashed = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (dni, nombre, apellido, email, contraseña, tipo_usuario) 
            VALUES ('$dni', '$nombre', '$apellido', '$email', '$password_hashed', '$tipo_usuario')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Usuario registrado con éxito.'); window.location.href='dashboard.php';</script>";
    } else {
        echo "<script>alert('Error al registrar: " . $conn->error . "');</script>";
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Usuario</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding-top: 80px;
            background-color: #f4fdf4;
            color: #002800;
        }

        .banner {
            background-color: #013201;
            color: white;
            text-align: center;
            padding: 20px;
            font-size: 22px;
            font-weight: bold;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.4);
        }

        h2 {
            text-align: center;
            margin-top: 20px;
            color: #013201;
        }

        form {
            max-width: 480px;
            margin: 30px auto;
            background-color: #ffffff;
            padding: 30px 25px;
            border-radius: 12px;
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.2);
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: 600;
            color: #003300;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        select {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #c0eac0;
            border-radius: 6px;
            background-color: #f3fff3;
            font-size: 15px;
        }

        input[type="submit"] {
            background-color: #046404;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            margin-top: 25px;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #007700;
        }

        .volver-btn {
            display: block;
            margin: 20px auto 0;
            background-color: #004d00;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 6px;
            text-align: center;
            text-decoration: none;
            width: 120px;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        .volver-btn:hover {
            background-color: #006600;
        }

        footer {
            background-color: #002800;
            color: white;
            text-align: center;
            padding: 10px;
            font-size: 13px;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>
<body>

<div class="banner">SISTEMA DE GESTIÓN DE INVENTARIOS - ESPEMOR</div>

<h2>Registrar Nuevo Usuario</h2>

<form method="POST" action="registro.php">
    <label for="dni">DNI:</label>
    <input type="text" name="dni" required>

    <label for="nombre">Nombre:</label>
    <input type="text" name="nombre" required>

    <label for="apellido">Apellido:</label>
    <input type="text" name="apellido" required>

    <label for="email">Correo institucional:</label>
    <input type="email" name="email" required>

    <label for="contraseña">Contraseña:</label>
    <input type="password" name="contraseña" required>

    <label for="password_confirm">Repetir contraseña:</label>
    <input type="password" name="password_confirm" required>

    <label for="tipo_usuario">Tipo de Usuario:</label>
    <select name="tipo_usuario" required>
        <option value="simple">Simple</option>
        <option value="privilegiado">Privilegiado</option>
    </select>

    <input type="submit" value="REGISTRAR">
    <a href="dashboard.php" class="volver-btn">VOLVER</a>
</form>

<footer>
    DESARROLLADO POR: CABO GOMEZ LUCA - ESCUADRÓN 39 - G.N.A.
</footer>

</body>
</html>
