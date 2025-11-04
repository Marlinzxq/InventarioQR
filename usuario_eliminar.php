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

// Verificar si se recibe el ID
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

// Si está activo, lo pasamos a inactivo
$nuevo_estado = ($usuario['estado'] == 'activo') ? 'inactivo' : 'activo';

$update = $conexion->prepare("UPDATE usuario SET estado = ? WHERE id = ?");
$update->bind_param("si", $nuevo_estado, $id);

if ($update->execute()) {
    header("Location: usuarios.php?edit=success");
    exit();
} else {
    echo "<script>alert('Error al cambiar el estado del usuario.'); window.location='usuarios.php';</script>";
}
?>
