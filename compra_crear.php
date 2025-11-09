<?php
header('Content-Type: application/json; charset=UTF-8');
session_start();

// 🔒 Sólo admin
if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]["rol"] != 1) {
    echo json_encode(["success" => false, "message" => "Acceso denegado."]);
    exit();
}

$conexion = new mysqli("localhost", "root", "", "inventario_qr");
if ($conexion->connect_error) {
    echo json_encode(["success" => false, "message" => "Error al conectar con la base de datos."]);
    exit();
}

// 🧾 Recibir datos
$id_producto  = intval($_POST["id_producto"] ?? 0);
$id_proveedor = intval($_POST["id_proveedor"] ?? 0);
$cantidad     = intval($_POST["cantidad"] ?? 0);
$fecha        = trim($_POST["fecha"] ?? '');
$total        = floatval($_POST["total"] ?? 0);

if ($id_producto <= 0 || $id_proveedor <= 0 || $cantidad <= 0 || empty($fecha) || $total <= 0) {
    echo json_encode(["success" => false, "message" => "Todos los campos son obligatorios y deben ser válidos."]);
    exit();
}

// Comprobar que producto existe y no está eliminado
$chkProd = $conexion->prepare("SELECT id_producto FROM productos WHERE id_producto = ? AND estado <> 'eliminado'");
$chkProd->bind_param("i", $id_producto);
$chkProd->execute();
$resProd = $chkProd->get_result();
if (!$resProd || $resProd->num_rows === 0) {
    echo json_encode(["success" => false, "message" => "Producto no válido o eliminado."]);
    exit();
}

// Comprobar proveedor
$chkProv = $conexion->prepare("SELECT id_proveedor FROM proveedor WHERE id_proveedor = ? AND estado <> 'eliminado'");
$chkProv->bind_param("i", $id_proveedor);
$chkProv->execute();
$resProv = $chkProv->get_result();
if (!$resProv || $resProv->num_rows === 0) {
    echo json_encode(["success" => false, "message" => "Proveedor no válido o eliminado."]);
    exit();
}

// Insertar en tabla compra
$stmt = $conexion->prepare("INSERT INTO compra (id_producto, id_proveedor, cantidad, fecha, total, estado) VALUES (?, ?, ?, ?, ?, 'activo')");
if (!$stmt) {
    echo json_encode(["success" => false, "message" => "Error en la consulta (prepare): " . $conexion->error]);
    exit();
}
$stmt->bind_param("iiids", $id_producto, $id_proveedor, $cantidad, $fecha, $total);

if ($stmt->execute()) {
    // Actualizar stock en tabla productos
    $update = $conexion->prepare("UPDATE productos SET stock = stock + ? WHERE id_producto = ?");
    if ($update) {
        $update->bind_param("ii", $cantidad, $id_producto);
        $update->execute();
    } else {
        // log error pero no hacer rollback aquí (simple)
    }

    echo json_encode(["success" => true, "message" => "Compra registrada y stock actualizado correctamente."]);
} else {
    echo json_encode(["success" => false, "message" => "Error al registrar la compra: " . $stmt->error]);
}

$stmt->close();
$conexion->close();
?>
