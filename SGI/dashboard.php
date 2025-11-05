<?php
session_start();
if (!isset($_SESSION['nombre'])) {
    header("Location: index.html");
    exit();
}
include("conexion.php");

$busqueda = isset($_GET['busqueda']) ? $_GET['busqueda'] : '';

$sql = "SELECT * FROM inventario WHERE 
            cuenta LIKE '%$busqueda%' OR 
            elemento LIKE '%$busqueda%' OR 
            detalles LIKE '%$busqueda%' OR 
            observaciones LIKE '%$busqueda%' OR 
            ubicacion LIKE '%$busqueda%'";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SGI | Inventario</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4fdf4;
            color: #002800;
        }

        .banner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #013201;
            color: white;
            padding: 15px 30px;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .banner h3, .banner h2, .banner p {
            margin: 5px 0;
        }

        .menu {
            position: relative;
        }

        .menu button {
            background-color: #046404;
            color: white;
            padding: 10px 15px;
            border: none;
            cursor: pointer;
            font-size: 16px;
            border-radius: 5px;
        }

        .menu-content {
            display: none;
            position: absolute;
            right: 0;
            background-color: #fff;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            min-width: 180px;
            border-radius: 4px;
        }

        .menu-content a {
            display: block;
            padding: 12px 16px;
            text-decoration: none;
            color: #002800;
        }

        .menu-content a:hover {
            background-color: #d1f4a3;
        }

        .menu:hover .menu-content {
            display: block;
        }

        .search-container {
            text-align: center;
            margin: 20px;
        }

        .search-container input {
            padding: 10px;
            width: 300px;
            border: 1px solid #046404;
            border-radius: 4px;
        }

        .search-container button {
            padding: 10px 15px;
            background-color: #046404;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .search-container button:hover {
            background-color: #034a03;
        }

        .button-container {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .button-container a button {
            background-color: #013201;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .button-container a button:hover {
            background-color: #035803;
        }

        table {
            width: 95%;
            margin: 0 auto;
            border-collapse: collapse;
            background-color: white;
            border: 1px solid #ccc;
            border-radius: 5px;
            overflow: hidden;
        }

        th {
            background-color: #013201;
            color: white;
            padding: 10px;
        }

        td {
            padding: 10px;
            text-align: center;
        }

        tr:nth-child(even) {
            background-color: #f2fff2;
        }

        tr:hover {
            background-color: #c5f5c5;
        }

        footer {
            background-color: #002800;
            color: white;
            text-align: center;
            padding: 12px;
            font-size: 13px;
            position: fixed;
            bottom: 0;
            width: 100%;
        }

        h2 {
            text-align: center;
            margin-top: 20px;
            color:rgb(255, 255, 255);
        }

        button.ver-imagen {
            background-color: #d1f4a3;
            color: #013201;
            border: none;
            padding: 6px 12px;
            cursor: pointer;
            border-radius: 5px;
        }

        button.ver-imagen:hover {
            background-color: #b6ea6f;
        }
    </style>
    <script>
        function verImagen(ruta) {
            if (ruta && ruta !== '') {
                var ventana = window.open("", "_blank", "width=600,height=400");
                ventana.document.write("<html><head><title>Imagen</title></head><body>");
                ventana.document.write("<img src='" + ruta + "' style='max-width:100%; height:auto;'>");
                ventana.document.write("</body></html>");
            } else {
                alert("No hay imagen disponible.");
            }
        }
    </script>
</head>
<body>

<div class="banner">
    <div>
        <h3>Bienvenido, <?php echo $_SESSION['nombre']; ?></h3>
        <p>Último inicio: <?php echo $_SESSION['hora_login'] ?? "No disponible"; ?></p>
    </div>
    <div><h2>SISTEMA DE GESTIÓN DE INVENTARIO</h2></div>
    <div class="menu">
        <button>☰ Menú</button>
        <div class="menu-content">
            <a href="registro.php">Registrar Usuario</a>
            <a href="usuarios.php">Ver Usuarios</a>
            <a href="historial.php">Historial</a>
            <a href="listas.php">Administrar Listas</a>
            <a href="logout.php">Cerrar sesión</a>
        </div>
    </div>
</div>

<div class="search-container">
    <form method="GET" action="dashboard.php">
        <input type="text" name="busqueda" placeholder="Buscar..." value="<?php echo htmlspecialchars($busqueda); ?>">
        <button type="submit">Buscar</button>
    </form>
</div>

<h2>Inventario</h2>

<div class="button-container">
    <a href="agregar_registro.php"><button>➕ Nuevo Elemento</button></a>
    <a href="exportar_csv.php" target="_blank"><button>📁 Exportar CSV</button></a>
    <a href="seleccion_elementos.php"><button>📋 Listas</button></a>
</div>

<table>
<tr>
    <th>N° Cuenta</th>
    <th>Elemento</th>
    <th>Detalles</th>
    <th>Estado</th>
    <th>Observaciones</th>
    <th>Ubicación</th>
    <th>Imagen</th>
    <th>Acciones</th>
</tr>
<?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['cuenta']}</td>
                <td>{$row['elemento']}</td>
                <td>{$row['detalles']}</td>
                <td>{$row['estado']}</td>
                <td>{$row['observaciones']}</td>
                <td>{$row['ubicacion']}</td>
                <td>" . (!empty($row['imagen']) ? "<button class='ver-imagen' onclick=\"verImagen('{$row['imagen']}')\">Ver Imagen</button>" : "No disponible") . "</td>
                <td>
                    <a href='modificar_registro.php?id={$row['id']}'>Modificar</a> |
                    <a href='eliminar_registro.php?id={$row['id']}' onclick='return confirm(\"¿Seguro que deseas eliminar este registro?\");'>Eliminar</a>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='8'>No se encontraron resultados</td></tr>";
}
?>
</table>

<footer>
    DESARROLLADO POR: CABO GOMEZ LUCA - ESCUADRÓN 39 - G.N.A.
</footer>

</body>
</html>
