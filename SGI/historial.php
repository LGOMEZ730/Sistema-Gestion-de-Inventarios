<?php
session_start();
include 'conexion.php';

// Verifica si el usuario está autenticado
if (!isset($_SESSION['dni'])) {
    header("Location: login.php");
    exit();
}

// Obtener el historial de la base de datos
$sql = "SELECT * FROM historial ORDER BY fecha_hora DESC";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial de Cambios</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            background-color: #f4f4f4;
        }

        header {
            background-color: #012501;
            color: white;
            padding: 20px;
            text-align: center;
        }

        nav {
            background-color: #024b02;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            color: white;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            margin-left: 20px;
        }

        nav a:hover {
            text-decoration: underline;
        }

        h2 {
            text-align: center;
            color: #012501;
            margin-top: 20px;
        }

        .container {
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ccc;
        }

        th {
            background-color: #024b02;
            color: white;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        footer {
            background-color: #012501;
            color: white;
            text-align: center;
            padding: 10px;
            font-size: 12px;
            position: fixed;
            bottom: 0;
            width: 100%;
        }

        .btn-volver {
            margin: 20px;
            display: inline-block;
            padding: 10px 20px;
            background-color: #024b02;
            color: white;
            border: none;
            border-radius: 4px;
            text-decoration: none;
        }

        .btn-volver:hover {
            background-color: #036b03;
        }
    </style>
</head>
<body>

<header>
    <h1>Historial de Cambios</h1>
</header>

<nav>
    <div>
         <?= $_SESSION['nombre'] . ' ' . $_SESSION['apellido'] ?> (<?= $_SESSION['tipo_usuario'] ?>)
    </div>
    <div>
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="logout.php">🔓 Cerrar Sesión</a>
    </div>
</nav>

<div class="container">
    <table>
        <thead>
            <tr>
                <th>Fecha y Hora</th>
                <th>DNI</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Acción</th>
                <th>Detalle</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($resultado->num_rows > 0): ?>
                <?php while ($fila = $resultado->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($fila['fecha_hora']) ?></td>
                        <td><?= htmlspecialchars($fila['dni']) ?></td>
                        <td><?= htmlspecialchars($fila['nombre']) ?></td>
                        <td><?= htmlspecialchars($fila['apellido']) ?></td>
                        <td><?= htmlspecialchars($fila['accion']) ?></td>
                        <td><?= htmlspecialchars($fila['detalle']) ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">No hay registros en el historial.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <a class="btn-volver" href="dashboard.php">← VOLVER</a>
</div>

<footer>
    DESARROLLADO POR: CABO GÓMEZ LUCA - ESCUADRÓN 39 - G.N.A.
</footer>

</body>
</html>
