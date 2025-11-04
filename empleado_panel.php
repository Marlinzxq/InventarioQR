<?php
session_start();

// Si no hay sesión activa, redirigir al login
if (!isset($_SESSION['usuario'])) {
  header("Location: login.html");
  exit;
}

$nombre = $_SESSION['usuario']['nombre'] ?? 'Empleado';
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel del Empleado</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: radial-gradient(circle at top right, #0a2a43, #031a27);
      color: #fff;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      overflow: hidden;
    }

    body::before {
      content: "";
      position: fixed;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle at center, rgba(0,255,200,0.15), transparent 60%);
      animation: moveLight 8s infinite alternate ease-in-out;
      z-index: -1;
    }

    @keyframes moveLight {
      from { transform: translate(0,0); }
      to { transform: translate(25%, 25%); }
    }

    .panel-card {
      background: rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(15px);
      border-radius: 20px;
      padding: 3rem;
      text-align: center;
      box-shadow: 0 0 25px rgba(0, 0, 0, 0.5);
      max-width: 500px;
      width: 90%;
      animation: fadeIn 1.2s ease-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    h1 {
      font-weight: 600;
      margin-bottom: 1rem;
      color: #00d2d3;
    }

    p {
      color: #bcd0db;
      margin-bottom: 2rem;
    }

    .btn-logout {
      background: linear-gradient(90deg, #00b894, #0984e3);
      color: white;
      border: none;
      border-radius: 12px;
      padding: 12px 30px;
      font-size: 1rem;
      font-weight: 500;
      transition: 0.3s ease;
      box-shadow: 0 0 15px rgba(0,180,200,0.3);
    }

    .btn-logout:hover {
      transform: scale(1.05);
      box-shadow: 0 0 20px rgba(0,180,200,0.6);
    }
  </style>
</head>
<body>
  <div class="panel-card">
    <h1>Bienvenido, <?php echo htmlspecialchars($nombre); ?> 👋</h1>
    <p>Has ingresado correctamente al panel de <strong>empleado</strong>.</p>

    <a href="logout.php" class="btn btn-logout">Cerrar sesión</a>
  </div>
</body>
</html>
