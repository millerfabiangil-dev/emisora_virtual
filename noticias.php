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
  <title>Noticias - Emisora La Máxima</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      background: linear-gradient(135deg, #ff9ff3, #f368e0);
      color: #333;
    }
    header {
      background: #341f97;
      color: #fff;
      padding: 20px;
      text-align: center;
    }
    nav {
      background: #5f27cd;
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
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 20px;
    }
    .noticia {
      background: #fff;
      border-radius: 15px;
      padding: 20px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
      transition: transform 0.3s;
    }
    .noticia:hover {
      transform: translateY(-5px);
    }
    .noticia h3 {
      margin-top: 0;
      color: #341f97;
    }
    .fecha {
      font-size: 14px;
      color: #888;
    }
  </style>
</head>
<body>
  <header>
    <h1>📰 Últimas Noticias - La Máxima</h1>
    <p>Entérate de lo más reciente en tu emisora favorita 🎶</p>
  </header>

  <nav>
    <a href="panel.php">⬅️ Volver al Panel</a>
  </nav>

  <main>
    <div class="noticia">
      <h3>🎤 Nuevo programa de la tarde</h3>
      <p class="fecha">Publicado: 30 Septiembre 2025</p>
      <p>DJ Max llega a La Máxima con un show interactivo lleno de sorpresas y entrevistas en vivo.</p>
    </div>

    <div class="noticia">
      <h3>📢 Sorteo de entradas</h3>
      <p class="fecha">Publicado: 29 Septiembre 2025</p>
      <p>Participa en el sorteo de entradas para el concierto del mes. Escúchanos y entérate cómo ganar.</p>
    </div>

    <div class="noticia">
      <h3>🎶 Estreno de nueva canción</h3>
      <p class="fecha">Publicado: 28 Septiembre 2025</p>
      <p>La Máxima te trae en primicia el nuevo hit de tu artista favorito. ¡No te lo pierdas!</p>
    </div>
  </main>
</body>
</html>