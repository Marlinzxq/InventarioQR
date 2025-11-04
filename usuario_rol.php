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

// Obtener ID del usuario
if (!isset($_GET["id"])) {
    header("Location: usuarios.php");
    exit();
}

$id = intval($_GET["id"]);

// Obtener datos del usuario
$stmt = $conexion->prepare("SELECT id, nombre, id_rol FROM usuario WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();

if (!$usuario) {
    header("Location: usuarios.php");
    exit();
}

// Actualizar rol
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nuevo_rol = intval($_POST["id_rol"]);

    $update = $conexion->prepare("UPDATE usuario SET id_rol = ? WHERE id = ?");
    $update->bind_param("ii", $nuevo_rol, $id);

    if ($update->execute()) {
        header("Location: usuarios.php?edit=success");
        exit();
    } else {
        $error = "Error al actualizar el rol.";
    }
}

// Obtener lista de roles
$roles = $conexion->query("SELECT id_rol, nombre FROM rol");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cambiar Rol - Inventario QR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm border-0 mx-auto" style="max-width: 500px;">
        <div class="card-header bg-primary text-white text-center">
            <h5><i class="bi bi-person-gear me-2"></i>Cambiar Rol del Usuario</h5>
        </div>
        <div class="card-body">
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-bold">Nombre del usuario</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($usuario['nombre']) ?>" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Seleccionar nuevo rol</label>
                    <select name="id_rol" class="form-select" required>
                        <option value="">Seleccione un rol</option>
                        <?php while ($rol = $roles->fetch_assoc()): ?>
                            <option value="<?= $rol['id_rol'] ?>" <?= $rol['id_rol'] == $usuario['id_rol'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($rol['nombre']) ?>
                            </option>
                        <?php endwhile; ?>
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
