<?php
include 'conexion.php';

$nombre   = $_POST['nombre'];
$email    = $_POST['email'];
$password = $_POST['password'];

$sql = "INSERT INTO usuarios (nombre, email, password, fecha_registro) 
        VALUES ('$nombre', '$email', '$password', NOW())";

?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro Exitoso - Emisora La Máxima</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #1dd1a1, #10ac84);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
      color: #fff;
    }
    .container {
      text-align: center;
      background: rgba(0,0,0,0.5);
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.3);
      animation: fadeIn 1s ease-in-out;
    }
    h2 {
      margin-bottom: 20px;
    }
    a {
      display: inline-block;
      margin-top: 20px;
      padding: 12px 25px;
      background: #fff;
      color: #10ac84;
      border-radius: 8px;
      text-decoration: none;
      font-weight: bold;
      transition: background 0.3s, color 0.3s;
    }
    a:hover {
      background: #10ac84;
      color: #fff;
    }
    @keyframes fadeIn {
      from {opacity: 0; transform: scale(0.9);}
      to {opacity: 1; transform: scale(1);}
    }
  </style>
</head>
<body>
  <div class="container">
    <?php
    if ($conn->query($sql) === TRUE) {
        echo "<h2>✅ Registro exitoso, bienvenido $nombre 🎶</h2>";
        echo "<a href='login.php'>Iniciar sesión</a>";
    } else {
        echo "<h2>❌ Error al registrar</h2>";
        echo "<p>" . $conn->error . "</p>";
        echo "<a href='registro.php'>Intentar de nuevo</a>";
    }
    $conn->close();
    ?>
  </div>
</body>
</html>
