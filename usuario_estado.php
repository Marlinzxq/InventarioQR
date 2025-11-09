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

if (!isset($_GET['id'])) {
    header("Location: usuarios.php");
    exit();
}

$id = intval($_GET['id']);

// Obtener estado actual del usuario
$stmt = $conexion->prepare("SELECT estado FROM usuario WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();

if (!$usuario) {
    header("Location: usuarios.php");
    exit();
}

// Determinar nuevo estado (activo <-> inactivo)
$nuevo_estado = ($usuario['estado'] === 'activo') ? 'inactivo' : 'activo';

$update = $conexion->prepare("UPDATE usuario SET estado = ? WHERE id = ?");
$update->bind_param("si", $nuevo_estado, $id);

if ($update->execute()) {
    // Redirigir indicando el nuevo estado para mostrar alerta específica
    $accion = ($nuevo_estado === 'activo') ? 'estado_activo' : 'estado_inactivo';
    header("Location: usuarios.php?estado={$nuevo_estado}&accion={$accion}");
    exit();
} else {
    // En caso de error devolver a la lista con mensaje genérico
    header("Location: usuarios.php?accion=estado_error");
    exit();
}
?>
