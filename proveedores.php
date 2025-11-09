<?php
session_start();
if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]["rol"] != 1) {
    header("Location: login.html");
    exit();
}

$conexion = new mysqli("localhost", "root", "", "inventario_qr");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// 🔹 Filtros y búsqueda
$filtro = isset($_GET['estado']) ? $_GET['estado'] : 'todos';
$busqueda = isset($_GET['buscar']) ? trim($_GET['buscar']) : '';

$busqueda_esc = $conexion->real_escape_string($busqueda);

// 🔹 Consulta base
$query = "
  SELECT id_proveedor, nombre, nit, telefono, email, estado
  FROM proveedor
  WHERE 1
";

// 🔹 Aplicar búsqueda
if ($busqueda_esc !== '') {
    $query .= " AND (nombre LIKE '%$busqueda_esc%' OR nit LIKE '%$busqueda_esc%' OR email LIKE '%$busqueda_esc%')";
}

// 🔹 Filtros
if ($filtro === 'todos') {
    $query .= " AND estado <> 'eliminado'";
} elseif ($filtro === 'eliminado') {
    $query .= " AND estado = 'eliminado'";
} else {
    $query .= " AND estado = '" . $conexion->real_escape_string($filtro) . "'";
}

$query .= " ORDER BY id_proveedor ASC";
$proveedores = $conexion->query($query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Gestión de Proveedores - Inventario QR</title>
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
      <a href="admin_panel.php" class="nav-link"><i class="bi bi-house-door-fill me-2"></i>Inicio</a>
      <a href="usuarios.php" class="nav-link"><i class="bi bi-people-fill me-2"></i>Usuarios</a>
      <a href="productos.php" class="nav-link"><i class="bi bi-box-seam me-2"></i>Productos</a>
      <a href="proveedores.php" class="nav-link active"><i class="bi bi-truck me-2"></i>Proveedores</a>
      <a href="compras.php" class="nav-link"><i class="bi bi-cart-fill me-2"></i>Compras</a>
      <a href="ventas.php" class="nav-link"><i class="bi bi-cash-stack me-2"></i>Ventas</a>
      <a href="clientes.php" class="nav-link"><i class="bi bi-person-circle me-2"></i>Clientes</a>
      <a href="logout.php" class="nav-link text-danger mt-3"><i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión</a>
    </nav>
  </aside>

  <!-- Contenido principal -->
  <main class="flex-grow-1 p-4">
    <div class="container-fluid">

      <!-- ✅ Contenedor para alertas dinámicas -->
      <div id="alertContainer"></div>

      <!-- ✅ Alertas de acciones -->
      <?php if (isset($_GET['accion'])): ?>
        <?php if ($_GET['accion'] === 'eliminado'): ?>
          <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="bi bi-trash3-fill me-2"></i> Proveedor eliminado correctamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        <?php elseif ($_GET['accion'] === 'restaurado'): ?>
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-arrow-clockwise me-2"></i> Proveedor restaurado correctamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        <?php elseif ($_GET['accion'] === 'editado'): ?>
          <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="bi bi-pencil-square me-2"></i> Datos del proveedor actualizados correctamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        <?php elseif ($_GET['accion'] === 'creado'): ?>
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-person-plus-fill me-2"></i> Proveedor registrado correctamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        <?php endif; ?>
      <?php endif; ?>

      <h2 class="fw-bold text-secondary mb-4"><i class="bi bi-truck me-2"></i>Gestión de Proveedores</h2>

      <!-- 🔍 Buscador + filtro -->
      <form method="GET" class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
        <div class="d-flex gap-2 mb-2">
          <input type="text" name="buscar" class="form-control" placeholder="Buscar proveedor..." value="<?= htmlspecialchars($busqueda) ?>">
          <select name="estado" class="form-select" onchange="this.form.submit()">
            <option value="todos" <?= $filtro == 'todos' ? 'selected' : '' ?>>Todos</option>
            <option value="activo" <?= $filtro == 'activo' ? 'selected' : '' ?>>Activos</option>
            <option value="eliminado" <?= $filtro == 'eliminado' ? 'selected' : '' ?>>Eliminados</option>
          </select>
        </div>
        <button class="btn btn-success btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#modalNuevoProveedor">
          <i class="bi bi-person-plus-fill me-1"></i> Agregar proveedor
        </button>
      </form>

      <!-- 🧾 Tabla -->
      <div class="card border-0 shadow-sm p-3">
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>NIT</th>
                <th>Teléfono</th>
                <th>Email</th>
                <th>Estado</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($proveedores && $proveedores->num_rows > 0): ?>
                <?php while ($row = $proveedores->fetch_assoc()): ?>
                  <tr>
                    <td><?= $row['id_proveedor'] ?></td>
                    <td><?= htmlspecialchars($row['nombre']) ?></td>
                    <td><?= htmlspecialchars($row['nit']) ?></td>
                    <td><?= htmlspecialchars($row['telefono']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td>
                      <span class="badge bg-<?= $row['estado'] == 'activo' ? 'success' : 'dark' ?>">
                        <?= ucfirst($row['estado']) ?>
                      </span>
                    </td>
                    <td>
                      <?php if ($row['estado'] !== 'eliminado'): ?>
                        <a href="proveedor_editar.php?id=<?= $row['id_proveedor'] ?>" class="btn btn-warning btn-sm" title="Editar"><i class="bi bi-pencil-square"></i></a>
                        <a href="proveedor_eliminar.php?id=<?= $row['id_proveedor'] ?>" class="btn btn-danger btn-sm" title="Eliminar"><i class="bi bi-trash"></i></a>
                      <?php else: ?>
                        <a href="proveedor_restaurar.php?id=<?= $row['id_proveedor'] ?>" class="btn btn-success btn-sm" title="Restaurar"><i class="bi bi-arrow-clockwise"></i></a>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endwhile; ?>
              <?php else: ?>
                <tr><td colspan="7" class="text-center text-muted">No se encontraron proveedores.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </main>
</div>

<!-- 🟢 Modal para nuevo proveedor -->
<div class="modal fade" id="modalNuevoProveedor" tabindex="-1" aria-labelledby="modalNuevoProveedorLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalNuevoProveedorLabel"><i class="bi bi-person-plus-fill me-2"></i>Nuevo Proveedor</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="formNuevoProveedor">
          <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">NIT</label>
            <input type="text" name="nit" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Correo electrónico</label>
            <input type="email" name="email" class="form-control">
          </div>
          <div class="text-end">
            <button type="submit" class="btn btn-primary">Guardar</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {
  // 🕒 Cerrar automáticamente las alertas después de 5 segundos
  document.querySelectorAll(".alert").forEach(alert => {
    setTimeout(() => {
      const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
      bsAlert.close();
    }, 5000);
  });

  // 🔍 Recargar todos los proveedores si el buscador queda vacío
  const inputBuscar = document.querySelector("input[name='buscar']");
  if (inputBuscar) {
    inputBuscar.addEventListener("input", () => {
      if (inputBuscar.value.trim() === "") {
        clearTimeout(window._timeoutBuscar);
        window._timeoutBuscar = setTimeout(() => {
          window.location.href = "proveedores.php?estado=todos";
        }, 400);
      }
    });
  }
});
</script>

<script src="assets/js/proveedores.js" defer></script>
</body>
</html>
