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
$filtro = isset($_GET['estado']) ? $_GET['estado'] : 'activo';
$busqueda = isset($_GET['buscar']) ? trim($_GET['buscar']) : '';

$busqueda_esc = $conexion->real_escape_string($busqueda);

// 🔹 Consulta base con JOIN (usar tablas correctas: compra, productos, proveedor)
$query = "
  SELECT c.id_compra, p.nombre AS producto, pr.nombre AS proveedor,
         c.cantidad, c.fecha, c.total, c.estado
  FROM compra c
  INNER JOIN productos p ON c.id_producto = p.id_producto
  INNER JOIN proveedor pr ON c.id_proveedor = pr.id_proveedor
  WHERE 1
";

// 🔹 Aplicar búsqueda
if ($busqueda_esc !== '') {
  $query .= " AND (p.nombre LIKE '%$busqueda_esc%' OR pr.nombre LIKE '%$busqueda_esc%')";
}

// 🔹 Filtros de estado
if ($filtro === 'todos') {
  // no añadimos filtro por estado
} else {
  $query .= " AND c.estado = '" . $conexion->real_escape_string($filtro) . "'";
}

$query .= " ORDER BY c.id_compra DESC";
$compras = $conexion->query($query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Gestión de Compras - Inventario QR</title>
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
      <a href="proveedores.php" class="nav-link"><i class="bi bi-truck me-2"></i>Proveedores</a>
      <a href="compras.php" class="nav-link active"><i class="bi bi-cart-fill me-2"></i>Compras</a>
      <a href="ventas.php" class="nav-link"><i class="bi bi-cash-stack me-2"></i>Ventas</a>
      <a href="clientes.php" class="nav-link"><i class="bi bi-person-circle me-2"></i>Clientes</a>
      <a href="logout.php" class="nav-link text-danger mt-3"><i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión</a>
    </nav>
  </aside>

  <!-- Contenido principal -->
  <main class="flex-grow-1 p-4">
    <div class="container-fluid">

      <!-- ✅ Contenedor de alertas -->
      <div id="alertContainer"></div>

      <!-- ✅ Alertas por acción -->
      <?php if (isset($_GET['accion'])): ?>
        <?php if ($_GET['accion'] === 'registrado'): ?>
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-cart-check-fill me-2"></i> Compra registrada correctamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        <?php elseif ($_GET['accion'] === 'eliminado'): ?>
          <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="bi bi-trash3-fill me-2"></i> Compra eliminada correctamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        <?php elseif ($_GET['accion'] === 'restaurado'): ?>
          <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="bi bi-arrow-clockwise me-2"></i> Compra restaurada correctamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        <?php endif; ?>
      <?php endif; ?>

      <h2 class="fw-bold text-secondary mb-4"><i class="bi bi-cart-fill me-2"></i>Gestión de Compras</h2>

      <!-- 🔍 Buscador + filtro -->
      <form method="GET" class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
        <div class="d-flex gap-2 mb-2">
          <input type="text" name="buscar" class="form-control" placeholder="Buscar compra..." value="<?= htmlspecialchars($busqueda) ?>">
          <select name="estado" class="form-select" onchange="this.form.submit()">
            <option value="activo" <?= $filtro == 'activo' ? 'selected' : '' ?>>Activas</option>
            <option value="eliminado" <?= $filtro == 'eliminado' ? 'selected' : '' ?>>Eliminadas</option>
            <option value="todos" <?= $filtro == 'todos' ? 'selected' : '' ?>>Todas</option>
          </select>
        </div>
        <button class="btn btn-success btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#modalNuevaCompra">
          <i class="bi bi-plus-circle-fill me-1"></i> Registrar compra
        </button>
      </form>

      <!-- 🧾 Tabla -->
      <div class="card border-0 shadow-sm p-3">
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Proveedor</th>
                <th>Cantidad</th>
                <th>Fecha</th>
                <th>Total</th>
                <th>Estado</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($compras && $compras->num_rows > 0): ?>
                <?php while ($row = $compras->fetch_assoc()): ?>
                  <tr>
                    <td><?= $row['id_compra'] ?></td>
                    <td><?= htmlspecialchars($row['producto']) ?></td>
                    <td><?= htmlspecialchars($row['proveedor']) ?></td>
                    <td><?= $row['cantidad'] ?></td>
                    <td><?= $row['fecha'] ?></td>
                    <td>$<?= number_format($row['total'], 2) ?></td>
                    <td>
                      <span class="badge bg-<?= $row['estado'] == 'activo' ? 'success' : 'dark' ?>">
                        <?= ucfirst($row['estado']) ?>
                      </span>
                    </td>
                    <td>
                      <?php if ($row['estado'] !== 'eliminado'): ?>
                        <a href="compra_eliminar.php?id=<?= $row['id_compra'] ?>" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></a>
                      <?php else: ?>
                        <a href="compra_restaurar.php?id=<?= $row['id_compra'] ?>" class="btn btn-success btn-sm"><i class="bi bi-arrow-clockwise"></i></a>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endwhile; ?>
              <?php else: ?>
                <tr><td colspan="8" class="text-center text-muted">No se encontraron compras.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </main>
</div>

<!-- 🟢 Modal para nueva compra -->
<div class="modal fade" id="modalNuevaCompra" tabindex="-1" aria-labelledby="modalNuevaCompraLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalNuevaCompraLabel"><i class="bi bi-plus-circle-fill me-2"></i>Nueva Compra</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="formNuevaCompra">
          <div class="mb-3">
            <label class="form-label">Producto</label>
            <select name="id_producto" class="form-select" required>
              <option value="">Seleccione un producto</option>
              <?php
              // OJO: tabla productos (con s)
              $productos = $conexion->query("SELECT id_producto, nombre FROM productos WHERE estado <> 'eliminado'");
              if ($productos) {
                while ($p = $productos->fetch_assoc()) {
                  echo "<option value='{$p['id_producto']}'>{$p['nombre']}</option>";
                }
              }
              ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Proveedor</label>
            <select name="id_proveedor" class="form-select" required>
              <option value="">Seleccione un proveedor</option>
              <?php
              $proveedores = $conexion->query("SELECT id_proveedor, nombre FROM proveedor WHERE estado <> 'eliminado'");
              if ($proveedores) {
                while ($pr = $proveedores->fetch_assoc()) {
                  echo "<option value='{$pr['id_proveedor']}'>{$pr['nombre']}</option>";
                }
              }
              ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Cantidad</label>
            <input type="number" name="cantidad" class="form-control" min="1" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Precio unitario</label>
            <input type="number" step="0.01" name="precio_unitario" id="precio_unitario" class="form-control" placeholder="Ej: 10000" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Fecha</label>
            <input type="date" name="fecha" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Total</label>
            <input type="number" step="0.01" name="total" id="total" class="form-control" required readonly>
          </div>
          <div class="text-end">
            <button type="submit" class="btn btn-primary">Guardar</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/compras.js" defer></script>

<!-- 🧮 Calcular total automáticamente (fallback) -->
<script>
document.addEventListener("DOMContentLoaded", () => {
  const cantidad = document.querySelector("#formNuevaCompra input[name='cantidad']");
  const precio = document.querySelector("#formNuevaCompra input[name='precio_unitario']");
  const total = document.querySelector("#formNuevaCompra input[name='total']");

  function calcularTotal() {
    const cant = parseFloat(cantidad.value) || 0;
    const prec = parseFloat(precio.value) || 0;
    total.value = (cant * prec).toFixed(2);
  }

  cantidad?.addEventListener("input", calcularTotal);
  precio?.addEventListener("input", calcularTotal);

  // 🕒 Cierre automático de alertas
  document.querySelectorAll(".alert").forEach(alert => {
    setTimeout(() => {
      const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
      bsAlert.close();
    }, 5000);
  });
});
</script>

</body>
</html>
