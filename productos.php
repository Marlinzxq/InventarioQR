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
  SELECT id_producto, nombre, categoria, descripcion, precio_compra, precio_venta, stock, codigo_qr, estado
  FROM productos
  WHERE 1
";

// 🔹 Filtros de búsqueda
if ($busqueda_esc !== '') {
    $query .= " AND (nombre LIKE '%$busqueda_esc%' OR categoria LIKE '%$busqueda_esc%')";
}

// 🔹 Filtros de estado
if ($filtro === 'todos') {
    $query .= " AND estado <> 'eliminado'";
} elseif ($filtro === 'eliminado') {
    $query .= " AND estado = 'eliminado'";
} elseif ($filtro === 'bajo_stock') {
    $query .= " AND stock BETWEEN 1 AND 5 AND estado <> 'eliminado'";
} elseif ($filtro === 'sin_stock') {
    $query .= " AND stock = 0 AND estado <> 'eliminado'";
} else {
    $query .= " AND estado = '" . $conexion->real_escape_string($filtro) . "'";
}

$query .= " ORDER BY id_producto ASC";
$productos = $conexion->query($query);

// 🔹 Contar alertas de stock
$alerta_bajo = $conexion->query("SELECT COUNT(*) AS total FROM productos WHERE stock BETWEEN 1 AND 5 AND estado <> 'eliminado'")->fetch_assoc()['total'];
$alerta_sin = $conexion->query("SELECT COUNT(*) AS total FROM productos WHERE stock = 0 AND estado <> 'eliminado'")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Gestión de Productos - Inventario QR</title>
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
      <a href="productos.php" class="nav-link active"><i class="bi bi-box-seam me-2"></i>Productos</a>
      <a href="proveedores.php" class="nav-link"><i class="bi bi-truck me-2"></i>Proveedores</a>
      <a href="compras.php" class="nav-link"><i class="bi bi-cart-fill me-2"></i>Compras</a>
      <a href="ventas.php" class="nav-link"><i class="bi bi-cash-stack me-2"></i>Ventas</a>
      <a href="clientes.php" class="nav-link"><i class="bi bi-person-circle me-2"></i>Clientes</a>
      <a href="logout.php" class="nav-link text-danger mt-3"><i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión</a>
    </nav>
  </aside>

  <!-- Contenido principal -->
  <main class="flex-grow-1 p-4">
    <div class="container-fluid">

      <!-- 🔔 Alertas automáticas -->
      <?php if ($alerta_bajo > 0 || $alerta_sin > 0): ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
          <i class="bi bi-exclamation-triangle-fill me-2"></i>
          <?php if ($alerta_bajo > 0) echo "⚠️ $alerta_bajo productos con bajo stock. "; ?>
          <?php if ($alerta_sin > 0) echo "❌ $alerta_sin productos sin stock."; ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <!-- ✅ Alertas de acciones -->
      <div id="alertContainer">
        <?php if (isset($_GET['accion'])): ?>
          <?php if ($_GET['accion'] === 'eliminado'): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              <i class="bi bi-trash3-fill me-2"></i> Producto eliminado correctamente.
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          <?php elseif ($_GET['accion'] === 'editado'): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              <i class="bi bi-check-circle-fill me-2"></i> Datos del producto actualizados correctamente.
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          <?php elseif ($_GET['accion'] === 'restaurado'): ?>
            <div class="alert alert-info alert-dismissible fade show" role="alert">
              <i class="bi bi-arrow-clockwise me-2"></i> Producto restaurado correctamente.
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          <?php elseif ($_GET['accion'] === 'creado'): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              <i class="bi bi-plus-circle-fill me-2"></i> Producto registrado correctamente.
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          <?php endif; ?>
        <?php endif; ?>
      </div>

      <h2 class="fw-bold text-secondary mb-4"><i class="bi bi-box-seam me-2"></i>Gestión de Productos</h2>

      <!-- 🔍 Buscador + filtro -->
      <form method="GET" class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
        <div class="d-flex gap-2 mb-2">
          <input type="text" name="buscar" class="form-control" placeholder="Buscar producto..." value="<?= htmlspecialchars($busqueda) ?>">
          <select name="estado" class="form-select" onchange="this.form.submit()">
            <option value="todos" <?= $filtro == 'todos' ? 'selected' : '' ?>>Todos</option>
            <option value="bajo_stock" <?= $filtro == 'bajo_stock' ? 'selected' : '' ?>>Bajo stock</option>
            <option value="sin_stock" <?= $filtro == 'sin_stock' ? 'selected' : '' ?>>Fuera de stock</option>
            <option value="eliminado" <?= $filtro == 'eliminado' ? 'selected' : '' ?>>Eliminados</option>
          </select>
        </div>
        <button class="btn btn-success btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#modalNuevoProducto">
          <i class="bi bi-plus-circle-fill me-1"></i> Agregar producto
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
                <th>Categoría</th>
                <th>Stock</th>
                <th>Estado</th>
                <th>Precio Venta</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($productos && $productos->num_rows > 0): ?>
                <?php while ($row = $productos->fetch_assoc()): ?>
                  <?php
                    if ($row['estado'] == 'eliminado') {
                      $badge = '<span class="badge bg-dark">Eliminado</span>';
                    } elseif ($row['stock'] == 0) {
                      $badge = '<span class="badge bg-danger">Fuera de stock</span>';
                    } elseif ($row['stock'] <= 5) {
                      $badge = '<span class="badge bg-warning text-dark">Bajo stock</span>';
                    } else {
                      $badge = '<span class="badge bg-success">Disponible</span>';
                    }
                  ?>
                  <tr>
                    <td><?= $row['id_producto'] ?></td>
                    <td><?= htmlspecialchars($row['nombre']) ?></td>
                    <td><?= htmlspecialchars($row['categoria']) ?></td>
                    <td><?= $row['stock'] ?></td>
                    <td><?= $badge ?></td>
                    <td>$<?= number_format($row['precio_venta'], 2) ?></td>
                    <td>
                      <?php if ($row['estado'] !== 'eliminado'): ?>
                        <a href="producto_editar.php?id=<?= $row['id_producto'] ?>" class="btn btn-warning btn-sm" title="Editar"><i class="bi bi-pencil-square"></i></a>
                        <a href="producto_eliminar.php?id=<?= $row['id_producto'] ?>" class="btn btn-danger btn-sm" title="Eliminar"><i class="bi bi-trash"></i></a>
                      <?php else: ?>
                        <a href="producto_restaurar.php?id=<?= $row['id_producto'] ?>" class="btn btn-success btn-sm" title="Restaurar"><i class="bi bi-arrow-clockwise"></i></a>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endwhile; ?>
              <?php else: ?>
                <tr><td colspan="7" class="text-center text-muted">No se encontraron productos.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </main>
</div>

<!-- 🟢 Modal para nuevo producto -->
<div class="modal fade" id="modalNuevoProducto" tabindex="-1" aria-labelledby="modalNuevoProductoLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalNuevoProductoLabel"><i class="bi bi-plus-circle-fill me-2"></i>Nuevo Producto</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="formNuevoProducto">
          <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Categoría</label>
            <input type="text" name="categoria" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control"></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Precio de compra</label>
            <input type="number" step="0.01" name="precio_compra" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Precio de venta</label>
            <input type="number" step="0.01" name="precio_venta" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Stock</label>
            <input type="number" name="stock" class="form-control" min="0" required>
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
<script src="assets/js/productos.js" defer></script>

<script>
document.addEventListener("DOMContentLoaded", () => {
  // Ocultar alertas automáticas
  document.querySelectorAll(".alert").forEach(alert => {
    setTimeout(() => {
      const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
      bsAlert.close();
    }, 5000);
  });

  // Redirigir si se borra el texto del buscador
  const inputBuscar = document.querySelector("input[name='buscar']");
  if (inputBuscar) {
    inputBuscar.addEventListener("input", () => {
      if (inputBuscar.value.trim() === "") {
        clearTimeout(window._buscarTimeout);
        window._buscarTimeout = setTimeout(() => {
          window.location.href = "productos.php?estado=todos";
        }, 400);
      }
    });
  }
});
</script>

</body>
</html>
