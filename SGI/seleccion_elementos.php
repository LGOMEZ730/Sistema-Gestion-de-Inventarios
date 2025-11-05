<?php
session_start();
if (!isset($_SESSION['nombre'])) {
    header("Location: index.html");
    exit();
}
include("conexion.php");

$busqueda = isset($_GET['busqueda']) ? $_GET['busqueda'] : '';
$sql = "SELECT * FROM inventario";
if (!empty($busqueda)) {
    $sql .= " WHERE 
                cuenta LIKE '%$busqueda%' OR 
                elemento LIKE '%$busqueda%' OR 
                detalles LIKE '%$busqueda%' OR 
                observaciones LIKE '%$busqueda%' OR 
                ubicacion LIKE '%$busqueda%'";
}
$result = $conn->query($sql);
$listas_result = $conn->query("SELECT * FROM listas ORDER BY fecha_creacion DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Seleccionar Elementos</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f6f8;
        }

        header {
            background-color: #013201;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            margin: 0;
            font-size: 20px;
        }

        .user-menu {
            position: relative;
            display: inline-block;
        }

        .user-menu button {
            background-color: #2e7d32;
            border: none;
            color: white;
            font-size: 14px;
            cursor: pointer;
        }

        .user-menu-content {
            display: none;
            position: absolute;
            right: 0;
            background-color: white;
            color: black;
            min-width: 160px;
            box-shadow: 0px 4px 8px rgba(0,0,0,0.1);
            z-index: 1;
            border-radius: 5px;
            overflow: hidden;
        }

        .user-menu-content a {
            color: black;
            padding: 10px 14px;
            text-decoration: none;
            display: block;
        }

        .user-menu-content a:hover {
            background-color: #f1f1f1;
        }

        .user-menu:hover .user-menu-content {
            display: block;
        }

        .main-container {
            display: flex;
            padding: 20px;
            gap: 20px;
        }

        .contenedor-principal {
            flex: 3;
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #2c3e50;
        }

        .busqueda-container {
            text-align: center;
            margin-bottom: 20px;
        }

        .busqueda-container input[type="text"] {
            width: 60%;
            max-width: 400px;
            padding: 10px;
            font-size: 14px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .busqueda-container button {
            padding: 10px 16px;
            background-color: #2e7d32;
            color: white;
            border: none;
            border-radius: 5px;
            margin-left: 10px;
            cursor: pointer;
        }

        .busqueda-container button:hover {
            background-color: #1b5e20;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #388e3c;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .form-crear-lista {
            display: flex;
            justify-content: center;
            gap: 10px;
            align-items: center;
            margin-top: 10px;
        }

        .form-crear-lista input[type="text"] {
            padding: 8px;
            font-size: 14px;
            border-radius: 5px;
            border: 1px solid #aaa;
            width: 250px;
        }

        .form-crear-lista button {
            padding: 10px 20px;
            background-color: #2c6e49;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .form-crear-lista button:hover {
            background-color: #1e4d33;
        }

        .volver-btn {
            display: inline-block;
            margin-top: 20px;
            background-color: #004d00;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
        }

        .volver-btn:hover {
            background-color: #003300;
        }

        .sidebar {
            flex: 1;
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            height: fit-content;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
        }

        .sidebar h3 {
            text-align: center;
            margin-bottom: 15px;
            color: #2c3e50;
        }

        .lista-item {
            margin-bottom: 12px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .lista-item a {
            text-decoration: none;
            color: #2e7d32;
            font-weight: bold;
        }

        .lista-item small {
            color: #666;
            font-size: 12px;
        }

        .lista-item button {
            background-color: #c62828;
            color: white;
            border: none;
            padding: 4px 8px;
            font-size: 12px;
            cursor: pointer;
            border-radius: 4px;
            margin-top: 5px;
        }

        .lista-item button:hover {
            background-color: #a31414;
        }
    </style>
</head>
<body>

<header>
    <h1>Seleccionar Elementos para Nueva Lista</h1>
    <div class="user-menu">
           <button>☰ Menú</button>
        <div class="user-menu-content">
            <a href="registro.php">Registrar Usuario</a>
            <a href="usuarios.php">Ver Usuarios</a>
            <a href="historial.php">Historial</a>
            <a href="listas.php">Administrar Listas</a>
            <a href="logout.php">Cerrar sesión</a>
        </div>
    </div>
</header>

<div class="main-container">

    <div class="contenedor-principal">
        

        <div class="busqueda-container">
            <form method="GET" action="seleccion_elementos.php">
                <input type="text" name="busqueda" placeholder="Buscar en inventario..." value="<?= htmlspecialchars($busqueda); ?>">
                <button type="submit">Buscar</button>
            </form>
        </div>

        <form method="POST" action="guardar_lista.php">
            <div class="form-crear-lista">
                <label for="nombre_lista"><strong>Nombre de la Lista:</strong></label>
                <input type="text" name="nombre_lista" id="nombre_lista" required>
                <button type="submit">Crear Lista</button>
            </div>

            <a href="dashboard.php" class="volver-btn">← Volver</a>

            <table>
                <tr>
                    <th>Seleccionar</th>
                    <th>N° Cuenta</th>
                    <th>Elemento</th>
                    <th>Detalles</th>
                    <th>Estado</th>
                    <th>Observaciones</th>
                    <th>Ubicación</th>
                </tr>
                <?php
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td><input type='checkbox' name='items[]' value='{$row['id']}'></td>
                                <td>{$row['cuenta']}</td>
                                <td>{$row['elemento']}</td>
                                <td>{$row['detalles']}</td>
                                <td>{$row['estado']}</td>
                                <td>{$row['observaciones']}</td>
                                <td>{$row['ubicacion']}</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='7'>No se encontraron resultados</td></tr>";
                }
                ?>
            </table>
        </form>
    </div>

    <div class="sidebar">
        <h3>📋 Listas Creadas</h3>
        <?php
        if ($listas_result && $listas_result->num_rows > 0) {
            while ($lista = $listas_result->fetch_assoc()) {
                echo "<div class='lista-item'>
                        <a href='ver_lista.php?id={$lista['id']}'>" . htmlspecialchars($lista['nombre']) . "</a><br>
                        <small>Creada: " . date("d/m/Y", strtotime($lista['fecha_creacion'])) . "</small>
                        <form method='POST' action='eliminar_lista.php'>
                            <input type='hidden' name='id_lista' value='{$lista['id']}'>
                            <button type='submit'>Eliminar</button>
                        </form>
                      </div>";
            }
        } else {
            echo "<p style='text-align:center;'>No hay listas aún.</p>";
        }
        ?>
    </div>

</div>

<script>
document.querySelectorAll(".lista-item form").forEach(form => {
    form.addEventListener("submit", async function (e) {
        e.preventDefault();
        if (!confirm("¿Eliminar esta lista?")) return;

        const formData = new FormData(this);

        const response = await fetch("eliminar_lista.php", {
            method: "POST",
            body: formData
        });

        const result = await response.json();
        if (result.status === "success") {
            this.closest(".lista-item").remove();
        } else {
            alert("Error al eliminar: " + result.message);
        }
    });
});
</script>

</body>
</html>
