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

$id = intval($_GET['id']);
$proveedor = $conexion->query("SELECT * FROM proveedor WHERE id_proveedor = $id")->fetch_assoc();

if (!$proveedor) {
  die("Proveedor no encontrado.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $nombre = trim($_POST["nombre"]);
  $nit = trim($_POST["nit"]);
  $telefono = trim($_POST["telefono"]);
  $email = trim($_POST["email"]);

  if (empty($nombre) || empty($nit)) {
    $mensaje = "Los campos Nombre y NIT son obligatorios.";
  } else {
    $stmt = $conexion->prepare("UPDATE proveedor SET nombre=?, nit=?, telefono=?, email=? WHERE id_proveedor=?");
    $stmt->bind_param("ssssi", $nombre, $nit, $telefono, $email, $id);

    if ($stmt->execute()) {
      header("Location: proveedores.php?accion=editado");
      exit();
    } else {
      $mensaje = "Error al actualizar el proveedor.";
    }
  }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Proveedor - Inventario QR</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Editar Proveedor</h5>
      </div>
      <div class="card-body">
        <?php if (isset($mensaje)): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($mensaje) ?></div>
        <?php endif; ?>

        <form method="POST">
          <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($proveedor['nombre']) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">NIT</label>
            <input type="text" name="nit" class="form-control" value="<?= htmlspecialchars($proveedor['nit']) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" class="form-control" value="<?= htmlspecialchars($proveedor['telefono']) ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Correo electrónico</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($proveedor['email']) ?>">
          </div>
          <div class="text-end">
            <a href="proveedores.php" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary">Guardar cambios</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
