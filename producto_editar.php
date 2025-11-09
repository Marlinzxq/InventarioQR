<?php
session_start();

// 🔒 Solo el administrador puede editar
if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]["rol"] != 1) {
    header("Location: login.html");
    exit();
}

// 🔌 Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "inventario_qr");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// 🧩 Validar ID del producto
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: productos.php");
    exit();
}

$id = intval($_GET['id']);
$producto = $conexion->query("SELECT * FROM productos WHERE id_producto = $id")->fetch_assoc();

if (!$producto) {
    die("Producto no encontrado.");
}

// 🧾 Actualizar producto
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"]);
    $categoria = trim($_POST["categoria"]);
    $descripcion = trim($_POST["descripcion"]);
    $precio_compra = floatval($_POST["precio_compra"]);
    $precio_venta = floatval($_POST["precio_venta"]);
    $stock = intval($_POST["stock"]);

    if (empty($nombre) || $precio_compra <= 0 || $precio_venta <= 0) {
        $mensaje = "Por favor, complete todos los campos obligatorios correctamente.";
    } else {
        $stmt = $conexion->prepare("UPDATE productos SET nombre=?, categoria=?, descripcion=?, precio_compra=?, precio_venta=?, stock=? WHERE id_producto=?");
        $stmt->bind_param("sssddii", $nombre, $categoria, $descripcion, $precio_compra, $precio_venta, $stock, $id);

        if ($stmt->execute()) {
            header("Location: productos.php?accion=editado");
            exit();
        } else {
            $mensaje = "Error al actualizar el producto.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Producto - Inventario QR</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Editar Producto</h5>
      </div>
      <div class="card-body">
        <?php if (isset($mensaje)): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($mensaje) ?></div>
        <?php endif; ?>

        <form method="POST">
          <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($producto['nombre']) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Categoría</label>
            <input type="text" name="categoria" class="form-control" value="<?= htmlspecialchars($producto['categoria']) ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control"><?= htmlspecialchars($producto['descripcion']) ?></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Precio de compra</label>
            <input type="number" step="0.01" name="precio_compra" class="form-control" value="<?= htmlspecialchars($producto['precio_compra']) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Precio de venta</label>
            <input type="number" step="0.01" name="precio_venta" class="form-control" value="<?= htmlspecialchars($producto['precio_venta']) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Stock</label>
            <input type="number" name="stock" class="form-control" value="<?= htmlspecialchars($producto['stock']) ?>" required min="0">
          </div>

          <div class="text-end">
            <a href="productos.php" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary">Guardar cambios</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
