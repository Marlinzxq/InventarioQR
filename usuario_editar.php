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
$usuario = $conexion->query("SELECT * FROM usuario WHERE id = $id")->fetch_assoc();

if (!$usuario) {
  die("Usuario no encontrado.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $nombre = trim($_POST["nombre"]);
  $email = trim($_POST["email"]);
  $telefono = trim($_POST["telefono"]);
  $id_rol = intval($_POST["id_rol"]);
  $password = $_POST["password"];

  if (empty($nombre) || empty($email) || empty($id_rol)) {
    $mensaje = "Todos los campos obligatorios deben completarse.";
  } else {
    // Si se cambia la contraseña
    if (!empty($password)) {
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $stmt = $conexion->prepare("UPDATE usuario SET nombre=?, email=?, telefono=?, password=?, id_rol=? WHERE id=?");
      $stmt->bind_param("ssssii", $nombre, $email, $telefono, $hash, $id_rol, $id);
    } else {
      $stmt = $conexion->prepare("UPDATE usuario SET nombre=?, email=?, telefono=?, id_rol=? WHERE id=?");
      $stmt->bind_param("sssii", $nombre, $email, $telefono, $id_rol, $id);
    }

    if ($stmt->execute()) {
      header("Location: usuarios.php?edit=success");
      exit();
    } else {
      $mensaje = "Error al actualizar el usuario.";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Usuario - Inventario QR</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Editar Usuario</h5>
      </div>
      <div class="card-body">
        <?php if (isset($mensaje)): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($mensaje) ?></div>
        <?php endif; ?>

        <form method="POST">
          <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($usuario['nombre']) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Correo electrónico</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($usuario['email']) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" class="form-control" value="<?= htmlspecialchars($usuario['telefono']) ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Nueva contraseña (opcional)</label>
            <input type="password" name="password" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Rol</label>
            <select name="id_rol" class="form-select" required>
              <option value="">Seleccione un rol</option>
              <?php
              $roles = $conexion->query("SELECT id_rol, nombre FROM rol");
              while ($rol = $roles->fetch_assoc()):
                $selected = $rol['id_rol'] == $usuario['id_rol'] ? 'selected' : '';
                echo "<option value='{$rol['id_rol']}' $selected>" . htmlspecialchars($rol['nombre']) . "</option>";
              endwhile;
              ?>
            </select>
          </div>

          <div class="text-end">
            <a href="usuarios.php" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary">Guardar cambios</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
