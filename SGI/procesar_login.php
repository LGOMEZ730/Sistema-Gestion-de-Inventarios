<?php
session_start();
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $dni = $_POST['dni'];
    $password = $_POST['password'];

    // Evitar inyección SQL
    $dni = $conn->real_escape_string($dni);

    // Buscar usuario por DNI
    $sql = "SELECT * FROM usuarios WHERE dni = '$dni'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Verificar contraseña
        if (password_verify($password, $row['contraseña'])) {
            date_default_timezone_set('America/Argentina/Buenos_Aires');

$_SESSION['dni'] = $row['dni'];
$_SESSION['nombre'] = $row['nombre'];
$_SESSION['apellido'] = $row['apellido']; // <-- IMPORTANTE
$_SESSION['tipo_usuario'] = $row['tipo_usuario'];
$_SESSION['hora_login'] = date('Y-m-d H:i:s');


            header("Location: dashboard.php");
            exit();
        } else {
            echo "<script>alert('Contraseña incorrecta.'); window.location.href='index.html';</script>";
        }
    } else {
        echo "<script>alert('Usuario no encontrado.'); window.location.href='index.html';</script>";
    }
}
?>
