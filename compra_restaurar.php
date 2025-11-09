<?php
session_start();

// 🔒 Solo el administrador puede restaurar
if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]["rol"] != 1) {
  header("Location: login.html");
  exit();
}

// 🔌 Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "inventario_qr");
if ($conexion->connect_error) {
  die("Error de conexión: " . $conexion->connect_error);
}

// 🧩 Verificar que venga el ID
if (!isset($_GET["id"])) {
  header("Location: compras.php");
  exit();
}

$id = intval($_GET["id"]);

// 🔍 Obtener datos de la compra
$compra = $conexion->query("SELECT id_producto, cantidad FROM compra WHERE id_compra = $id AND estado = 'eliminado'")->fetch_assoc();

if (!$compra) {
  header("Location: compras.php");
  exit();
}

$id_producto = $compra["id_producto"];
$cantidad = $compra["cantidad"];

// 🔄 Restaurar compra y aumentar el stock
$conexion->begin_transaction();
try {
  // Cambiar estado a activo
  $conexion->query("UPDATE compra SET estado = 'activo' WHERE id_compra = $id");

  // Aumentar el stock del producto
  $conexion->query("UPDATE producto SET stock = stock + $cantidad WHERE id_producto = $id_producto");

  $conexion->commit();
  header("Location: compras.php?accion=restaurado");
} catch (Exception $e) {
  $conexion->rollback();
  header("Location: compras.php?accion=error");
}

$conexion->close();
?>
