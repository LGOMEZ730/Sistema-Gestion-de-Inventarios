<?php
session_start();
if (!isset($_SESSION['nombre'])) {
    header("Location: index.html");
    exit();
}

include 'conexion.php';
$result = $conn->query("SELECT * FROM listas ORDER BY fecha_creacion DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SGI | Listas</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding-bottom: 60px;
        }
        .banner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #004d00;
            color: white;
            padding: 10px 20px;
        }
        .banner-left, .banner-right {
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
            min-width: 180px;
            box-shadow: 0px 4px 8px rgba(0,0,0,0.2);
            z-index: 1;
        }
        .menu-content a {
            color: black;
            padding: 15px;
            display: block;
            text-decoration: none;
        }
        .menu-content a:hover {
            background-color: rgba(156, 198, 16, 0.85);
        }
        .menu:hover .menu-content {
            display: block;
        }
        .container {
            padding: 20px;
        }
        .crear-lista {
            display: inline-block;
            margin-bottom: 15px;
            padding: 10px 15px;
            background-color: rgb(1, 50, 1);
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .crear-lista:hover {
            background-color: rgb(5, 67, 5);
        }
        ul#lista-contenedor {
            list-style-type: none;
            padding: 0;
        }
        ul#lista-contenedor li {
            background: #f9f9f9;
            margin-bottom: 10px;
            padding: 15px;
            border-radius: 5px;
            border-left: 5px solid #004d00;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .acciones a {
            background-color: red;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            font-size: 13px;
            border-radius: 4px;
        }
        .acciones a:hover {
            background-color: darkred;
        }
        footer {
            background-color:rgb(1, 37, 1);
            color: white;
            text-align: center;
            padding: 10px;
            font-size: 12px;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
                .volver-btn {
          background-color: rgb(1, 50, 1);
            display: inline-block;
            margin-bottom: 15px;
            padding: 10px 15px;
            background-color: rgb(1, 50, 1);
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
          .volver-btn:hover {
            background-color: rgb(5, 67, 5);
          }
    </style>
</head>
<body>

<div class="banner">
    <div class="banner-left">
        <h3>Bienvenido, <?php echo $_SESSION['nombre']; ?></h3>
        <p style="font-size: 14px; color: lightgray;">
            Último inicio de sesión: <?php echo isset($_SESSION['hora_login']) ? $_SESSION['hora_login'] : "No disponible"; ?>
        </p>
    </div>
    <div class="banner-center">
        <h2>SISTEMA DE GESTIÓN DE INVENTARIO</h2>
    </div>
    <div class="banner-right">
        <div class="menu">
            <button class="menu-button">&#9776;</button>
            <div class="menu-content">
                <a href="dashboard.php">Inicio</a>
                <a href="registro.php">Registrar Usuario</a>
                <a href="usuarios.php">Ver Usuarios</a>
                <a href="historial.php">Historial</a>
                
                <a href="logout.php">Cerrar sesión</a>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <h2>Listas de Selección</h2>
     <a href="seleccion_elementos.php" class="volver-btn">← Volver</a>
    <a href="seleccion_elementos.php" class="crear-lista">➕ Crear Nueva Lista</a>
   
    <ul id="lista-contenedor">
        <?php while ($row = $result->fetch_assoc()): ?>
            <li id="lista-<?= $row['id'] ?>">
                <div>
                    <a href="ver_lista.php?id=<?= $row['id'] ?>" style="font-weight: bold; color: #004d00;">
                        <?= htmlspecialchars($row['nombre']) ?>
                    </a>
                    <div style="font-size: 12px; color: gray;">
                        Creada el: <?= date("d/m/Y", strtotime($row['fecha_creacion'])) ?>
                    </div>
                </div>
                <span class="acciones">
                    <a href="eliminar_lista.php?id=<?= $row['id'] ?>" onclick="return confirm('¿Eliminar esta lista?');">Eliminar</a>
                </span>
            </li>
        <?php endwhile; ?>
    </ul>
</div>

<footer>
    DESARROLLADO POR: CABO GOMEZ LUCA - ESCUADRÓN 39 - G.N.A.
</footer>

</body>
</html>
