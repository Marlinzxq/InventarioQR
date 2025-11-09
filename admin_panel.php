<?php
session_start();

// Verificar que el usuario haya iniciado sesión y sea administrador
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 1) {
  header("Location: login.html");
  exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Panel Administrador - Inventario QR</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

<div class="d-flex">

  <!-- Sidebar -->
  <aside class="sidebar shadow-lg">
    <div class="sidebar-header text-center py-4">
      <img src="assets/img/logo.png" alt="Logo" class="logo mb-2">
      <h5 class="fw-bold text-white">Inventario QR</h5>
    </div>

    <nav class="nav flex-column px-3">
      <a href="#" class="nav-link active"><i class="bi bi-house-door-fill me-2"></i>Inicio</a>
      <a href="usuarios.php" class="nav-link"><i class="bi bi-people-fill me-2"></i>Usuarios</a>
      <a href="productos.php" class="nav-link"><i class="bi bi-box-seam me-2"></i>Productos</a>
      <a href="proveedores.php" class="nav-link"><i class="bi bi-truck me-2"></i>Proveedores</a>
      <a href="compras.php"  class="nav-link"><i class="bi bi-cart-fill me-2"></i>Compras</a>
      <a href="ventas.php"  class="nav-link"><i class="bi bi-cash-stack me-2"></i>Ventas</a>
      <a href="clientes.php"  class="nav-link"><i class="bi bi-person-circle me-2"></i>Clientes</a> 
      <a href="logout.php" class="nav-link text-danger mt-3"><i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión</a>
    </nav>
  </aside>

  <!-- Contenido principal -->
  <main class="flex-grow-1 p-4">
    <div class="container-fluid">
      <h2 class="fw-bold text-secondary mb-4">
        Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']['nombre']); ?> 👋
      </h2>
      <div class="card border-0 shadow-sm p-4">
        <h5>Resumen general</h5>
        <p class="text-muted">Desde este panel podrás gestionar usuarios, productos, proveedores, compras, clientes y ventas.</p>
      </div>
    </div>
  </main>

</div>
<a href="logout.php" class="btn btn-logout">Cerrar sesión</a>

</body>
</html>

 