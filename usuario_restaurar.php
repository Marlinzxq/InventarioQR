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

$stmt = $conexion->prepare("UPDATE usuario SET estado = 'activo' WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: usuarios.php?estado=activo&accion=restaurado");

} else {
    echo "<script>alert('Error al restaurar el usuario.'); window.location='usuarios.php';</script>";
}
exit();
?>
