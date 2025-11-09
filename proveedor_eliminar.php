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
    header("Location: proveedores.php");
    exit();
}

$id = intval($_GET['id']);

$stmt = $conexion->prepare("UPDATE proveedor SET estado = 'eliminado' WHERE id_proveedor = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: proveedores.php?accion=eliminado");
} else {
    echo "<script>alert('Error al eliminar el proveedor.'); window.location='proveedores.php';</script>";
}
exit();
?>
