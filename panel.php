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
  <title>Panel - Emisora La Máxima</title>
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
      margin: 0 15px;
      text-decoration: none;
      font-weight: bold;
      transition: color 0.3s;
    }
    nav a:hover {
      color: #ffdd59;
    }
    main {
      padding: 30px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 20px;
    }
    .card {
      background: #fff;
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
      transition: transform 0.3s;
    }
    .card:hover {
      transform: translateY(-5px);
    }
    .card h2 {
      margin-top: 0;
      color: #10ac84;
    }
    .btn {
      display: inline-block;
      margin-top: 10px;
      padding: 10px 20px;
      border-radius: 8px;
      background: #10ac84;
      color: #fff;
      text-decoration: none;
      font-weight: bold;
      transition: background 0.3s;
    }
    .btn:hover {
      background: #0e8d6f;
    }
  </style>
</head>
<body>
  <header>
    <h1>📻 Bienvenido, <?= $_SESSION['usuario']; ?>!</h1>
    <p>Disfruta de la mejor música y mantente informado 🎶</p>
  </header>

  <nav>
    <a href="programacion.php">📅 Programación</a>
    <a href="noticias.php">📰 Noticias</a>
    <a href="biblioteca.php">🎧 Música</a>
    <a href="cerrar_sesion.php">🚪 Cerrar Sesión</a>
  </nav>

  <main>
    <!-- Noticias -->
    <div class="card">
      <h2>📰 Últimas Noticias</h2>
      <p>🎤 Nuevo programa de la tarde con DJ Max.</p>
      <p>📢 Sorteo de entradas para el concierto del mes.</p>
      <a href="noticias.php" class="btn">Ver más</a>
    </div>

    <!-- Programación musical -->
    <div class="card">
      <h2>🎶 Programación Musical</h2>
      <p>✅ Salsa y Merengue: 8:00 AM - 10:00 AM</p>
      <p>✅ Reguetón Hits: 10:00 AM - 1:00 PM</p>
      <p>✅ Música Variada: 2:00 PM - 6:00 PM</p>
      <a href="programacion.php" class="btn">Ver programación</a>
    </div>

    <!-- Música / Reproductor -->
    <div class="card">
      <h2>🎧 Reproductor en Vivo</h2>
      <p>Escucha nuestra emisora en línea.</p>
      <!-- Aquí luego se puede integrar un reproductor de audio -->
      <audio controls>
        <source src="musica/cancion1.mp3" type="audio/mpeg">
        Tu navegador no soporta audio en vivo.
      </audio>
    </div>
  </main>
</body>
</html>