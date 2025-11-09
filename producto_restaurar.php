<?php
session_start();

// Verificar si el usuario tiene permisos de administrador
if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]["rol"] != 1) {
  header("Location: login.html");
  exit();
}

// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "inventario_qr");
if ($conexion->connect_error) {
  die("Error de conexión: " . $conexion->connect_error);
}

// Verificar si llega un ID válido
if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
  header("Location: productos.php");
  exit();
}

$id = intval($_GET["id"]);

// Verificar que el producto exista y esté eliminado
$consulta = $conexion->query("SELECT * FROM productos WHERE id_producto = $id AND estado = 'eliminado'");
if ($consulta->num_rows === 0) {
  header("Location: productos.php");
  exit();
}

// Restaurar el producto (cambiar estado a activo)
$restaurar = $conexion->prepare("UPDATE productos SET estado = 'activo' WHERE id_producto = ?");
$restaurar->bind_param("i", $id);

if ($restaurar->execute()) {
  header("Location: productos.php?accion=restaurado");
  exit();
} else {
  die("Error al restaurar el producto: " . $conexion->error);
}
?>
