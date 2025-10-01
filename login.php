<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Iniciar Sesión - Emisora Virtual</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <h1>🎵 Iniciar Sesión - Emisora La Máxima</h1>
  <form action="login_procesar.php" method="POST">
    <label>Email:</label>
    <input type="email" name="email" required><br><br>

    <label>Contraseña:</label>
    <input type="password" name="password" required><br><br>

    <button type="submit">Entrar</button>
  </form>
</body>
</html>