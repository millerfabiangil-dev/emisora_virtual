<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Emisora La Máxima</title>
  <style>
    /* Fuente y estilos base */
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
      background: linear-gradient(135deg, #ff416c, #ff4b2b);
      color: #fff;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      height: 100vh;
      text-align: center;
      overflow: hidden;
    }

    header h1 {
      font-size: 2.5rem;
      margin-bottom: 15px;
      animation: fadeInDown 1s ease;
    }

    main p {
      font-size: 1.2rem;
      margin-bottom: 30px;
      max-width: 600px;
      line-height: 1.6;
      animation: fadeIn 1.2s ease;
    }

    /* Botones */
    .btn {
      display: inline-block;
      margin: 10px;
      padding: 12px 25px;
      border-radius: 30px;
      background: #fff;
      color: #ff416c;
      text-decoration: none;
      font-weight: bold;
      font-size: 1rem;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
      transition: all 0.3s ease;
    }

    .btn:hover {
      background: #ff416c;
      color: #fff;
      transform: scale(1.1);
    }

    /* Animaciones */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInDown {
      from { opacity: 0; transform: translateY(-30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Ondas de fondo (decorativo) */
    .wave {
      position: absolute;
      bottom: 0;
      left: 0;
      width: 200%;
      height: 200px;
      background: rgba(255,255,255,0.1);
      border-radius: 100%;
      animation: wave 6s infinite linear;
    }

    .wave:nth-child(2) {
      animation-delay: -3s;
      background: rgba(255,255,255,0.15);
    }

    @keyframes wave {
      from { transform: translateX(0); }
      to { transform: translateX(-50%); }
    }
  </style>
</head>
<body>
  <header>
    <h1>🎶 Bienvenido a Emisora <span style="color:yellow;">La Máxima</span> 🎶</h1>
  </header>

  <main>
    <p>Tu emisora virtual favorita.  
    Regístrate o inicia sesión para ser parte de nuestra comunidad de oyentes 🎧</p>
    
    <!-- Botón de registro -->
    <a href="registro.php" class="btn">👉 Regístrate</a>
    
    <!-- Botón de login -->
    <a href="login.php" class="btn">🔑 Iniciar Sesión</a>
  </main>

  <!-- Ondas animadas -->
  <div class="wave"></div>
  <div class="wave"></div>
</body>
</html>
