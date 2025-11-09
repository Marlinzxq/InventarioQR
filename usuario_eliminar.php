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

// Verificar que el usuario exista
$stmt = $conexion->prepare("SELECT estado FROM usuario WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();

if (!$usuario) {
    header("Location: usuarios.php");
    exit();
}

// Si ya está eliminado, restaurarlo
if ($usuario['estado'] === 'eliminado') {
    $nuevo_estado = 'activo';
    $accion = 'reactivado';
} else {
    $nuevo_estado = 'eliminado';
    $accion = 'eliminado';
}

// Actualizar estado
$update = $conexion->prepare("UPDATE usuario SET estado = ? WHERE id = ?");
$update->bind_param("si", $nuevo_estado, $id);

if ($update->execute()) {
    header("Location: usuarios.php?estado={$nuevo_estado}&accion={$accion}");
    exit();
} else {
    echo "<script>alert('Error al actualizar el estado del usuario.'); window.location='usuarios.php';</script>";
    exit();
}
?>
