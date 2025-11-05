<?php
session_start();
if (!isset($_SESSION['nombre'])) {
    header("Location: index.html");
    exit();
}

include("conexion.php");

// Solo el usuario ADMIN.ESPEMOR puede modificar y eliminar
$es_admin = ($_SESSION['nombre'] === "ADMIN.ESPEMOR");

// Consulta de usuarios
$sql = "SELECT dni, nombre, apellido, tipo_usuario FROM usuarios";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Usuarios</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eaeaea;
            margin: 0;
            padding: 0;
        }

        .banner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #004d00;
            color: white;
            padding: 10px 20px;
        }

        .banner-left,
        .banner-right {
            width: 20%;
        }

        .banner-center {
            width: 60%;
            text-align: center;
        }

        .menu {
            position: relative;
            display: inline-block;
        }

        .menu button {
            background-color: rgb(1, 40, 1);
            color: white;
            border: none;
            padding: 15px;
            cursor: pointer;
        }

        .menu-content {
            display: none;
            position: absolute;
            right: 0;
            background-color: white;
            min-width: 160px;
            box-shadow: 0px 4px 8px rgba(0,0,0,0.2);
            z-index: 1;
        }

        .menu-content a {
            color: black;
            padding: 20px;
            display: block;
            text-decoration: none;
        }

        .menu-content a:hover {
            background-color: rgba(156, 198, 16, 0.85);
        }

        .menu:hover .menu-content {
            display: block;
        }

        h2 {
            text-align: center;
            color: #004d00;
            margin-top: 20px;
        }

        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
            background-color: white;
        }

        th, td {
            border: 1px solid #cccccc;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #004d00;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .btn {
            padding: 6px 12px;
            font-size: 14px;
            border: none;
            color: white;
            background-color: rgb(1, 50, 1);
            cursor: pointer;
            border-radius: 5px;
            text-decoration: none;
        }

        .btn:hover {
            background-color: rgb(5, 67, 5);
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

        .volver-btn {
            display: block;
            width: fit-content;
            margin: 20px auto;
        }
    </style>
</head>
<body>

<!-- Banner superior -->
<div class="banner">
    <div class="banner-left">
        <h3>Bienvenido, <?php echo $_SESSION['nombre']; ?></h3>
        <p style="font-size: 14px; color: lightgray;">
            Último inicio: <?php echo $_SESSION['hora_login'] ?? 'N/D'; ?>
        </p>
    </div>
    <div class="banner-center">
        <h2>LISTADO DE USUARIOS</h2>
    </div>
    <div class="banner-right">
        <div class="menu">
            <button class="menu-button">&#9776;</button>
            <div class="menu-content">
                <a href="dashboard.php">Inicio</a>
                <a href="registro.php">Registrar Usuario</a>
                <a href="logout.php">Cerrar Sesión</a>
            </div>
        </div>
    </div>
</div>

<!-- Tabla de usuarios -->
<table>
    <tr>
        <th>DNI</th>
        <th>Nombre</th>
        <th>Apellido</th>
        <th>Tipo Usuario</th>
        <?php if ($es_admin): ?>
            <th>Acciones</th>
        <?php endif; ?>
    </tr>

    <?php
    if ($resultado->num_rows > 0) {
        while ($row = $resultado->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['dni']}</td>
                    <td>{$row['nombre']}</td>
                    <td>{$row['apellido']}</td>
                    <td>{$row['tipo_usuario']}</td>";

            if ($es_admin) {
                echo "<td>
                        <a class='btn' href='modificar_usuario.php?dni={$row['dni']}'>Modificar</a>
                        <a class='btn' href='eliminar_usuario.php?dni={$row['dni']}' onclick='return confirm(\"¿Deseas eliminar este usuario?\")'>Eliminar</a>
                      </td>";
            }

            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='5'>No hay usuarios registrados.</td></tr>";
    }
    ?>
</table>

<!-- Botón volver -->
<a href="dashboard.php" class="btn volver-btn">VOLVER</a>

<footer>
    DESARROLLADO POR: CABO GOMEZ LUCA - ESCUADRÓN 39 - G.N.A.
</footer>

</body>
</html>
