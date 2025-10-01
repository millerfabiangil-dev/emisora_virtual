<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Programación Musical - Emisora La Máxima</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      background: linear-gradient(135deg, #1dd1a1, #10ac84);
      color: #333;
    }
    header {
      background: #222f3e;
      color: #fff;
      padding: 20px;
      text-align: center;
    }
    nav {
      background: #576574;
      padding: 10px;
      text-align: center;
    }
    nav a {
      color: #fff;
      text-decoration: none;
      font-weight: bold;
      transition: color 0.3s;
    }
    nav a:hover {
      color: #ffdd59;
    }
    main {
      padding: 30px;
    }
    h1 {
      margin: 0;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    th, td {
      padding: 15px;
      text-align: center;
    }
    th {
      background: #10ac84;
      color: white;
      font-size: 18px;
    }
    tr:nth-child(even) {
      background: #f1f2f6;
    }
    tr:hover {
      background: #dfe4ea;
      transition: 0.3s;
    }
    td {
      font-size: 16px;
    }
  </style>
</head>
<body>
  <header>
    <h1>🎶 Programación Musical</h1>
    <p>Descubre nuestros programas y acompáñanos en cada momento del día 📻</p>
  </header>

  <nav>
    <a href="panel.php">⬅️ Volver al Panel</a>
  </nav>

  <main>
    <table>
      <tr>
        <th>Horario</th>
        <th>Programa</th>
        <th>DJ / Locutor</th>
      </tr>
      <tr>
        <td>06:00 AM - 09:00 AM</td>
        <td>🌅 Despierta con La Máxima</td>
        <td>DJ Camilo</td>
      </tr>
      <tr>
        <td>09:00 AM - 12:00 PM</td>
        <td>🔥 Éxitos del Momento</td>
        <td>DJ Andrea</td>
      </tr>
      <tr>
        <td>12:00 PM - 03:00 PM</td>
        <td>🎤 La Hora Urbana</td>
        <td>DJ Kevin</td>
      </tr>
      <tr>
        <td>03:00 PM - 06:00 PM</td>
        <td>🎶 Clásicos de Ayer y Hoy</td>
        <td>DJ Laura</td>
      </tr>
      <tr>
        <td>06:00 PM - 09:00 PM</td>
        <td>🌙 La Noche en La Máxima</td>
        <td>DJ Sebastián</td>
      </tr>
    </table>
  </main>
</body>
</html>