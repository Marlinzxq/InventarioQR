<?php
session_start();

// 🔒 Solo el administrador puede eliminar
if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]["rol"] != 1) {
  header("Location: login.html");
  exit();
}

// 🔌 Conexión
$conexion = new mysqli("localhost", "root", "", "inventario_qr");
if ($conexion->connect_error) {
  die("Error de conexión: " . $conexion->connect_error);
}

// 🧩 Verificar ID
if (!isset($_GET["id"])) {
  header("Location: compras.php");
  exit();
}

$id = intval($_GET["id"]);

// 🧾 Buscar datos de la compra
$compra = $conexion->query("SELECT id_producto, cantidad FROM compra WHERE id_compra = $id AND estado = 'activo'")->fetch_assoc();

if (!$compra) {
  header("Location: compras.php");
  exit();
}

$id_producto = $compra["id_producto"];
$cantidad = $compra["cantidad"];

// 🔄 Restar stock (ya que la compra se elimina)
$conexion->begin_transaction();
try {
  // Cambiar estado
  $conexion->query("UPDATE compra SET estado = 'eliminado' WHERE id_compra = $id");

  // Restar stock del producto
  $conexion->query("UPDATE producto SET stock = GREATEST(stock - $cantidad, 0) WHERE id_producto = $id_producto");

  $conexion->commit();
  header("Location: compras.php?accion=eliminado");
} catch (Exception $e) {
  $conexion->rollback();
  header("Location: compras.php?accion=error");
}

$conexion->close();
?>
