<?php
session_start();

// 🔒 Solo el administrador puede eliminar
if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]["rol"] != 1) {
    header("Location: login.html");
    exit();
}

// 🔌 Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "inventario_qr");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// 🧩 Validar que se haya recibido el ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: productos.php");
    exit();
}

$id = intval($_GET['id']);

// 🔹 Verificar si el producto existe y no esté ya eliminado
$check = $conexion->prepare("SELECT id_producto FROM productos WHERE id_producto = ? AND estado <> 'eliminado'");
$check->bind_param("i", $id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows === 0) {
    header("Location: productos.php");
    exit();
}

// 🔸 Actualizar estado a 'eliminado' (borrado lógico)
$stmt = $conexion->prepare("UPDATE productos SET estado = 'eliminado' WHERE id_producto = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: productos.php?accion=eliminado");
    exit();
} else {
    echo "<script>alert('Error al eliminar el producto.'); window.location='productos.php';</script>";
    exit();
}
?>
