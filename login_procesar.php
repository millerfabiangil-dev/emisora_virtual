<?php
session_start();
include 'conexion.php';

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM usuarios WHERE email='$email' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $usuario = $result->fetch_assoc();
    $_SESSION['usuario'] = $usuario['nombre'];
    header("Location: panel.php");
    exit();
} else {
    echo "<p style='color:red;'>❌ Usuario o contraseña incorrectos.</p>";
    echo "<a href='login.php'>Volver</a>";
}
?>