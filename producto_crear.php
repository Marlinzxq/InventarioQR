<?php
header('Content-Type: application/json; charset=UTF-8');
session_start();

// 🔒 Verificación de permisos
if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]["rol"] != 1) {
    echo json_encode(['success' => false, 'message' => 'Acceso no autorizado.']);
    exit();
}

// 🔌 Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "inventario_qr");
if ($conexion->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Error de conexión a la base de datos.']);
    exit();
}

// 📦 Procesamiento del formulario
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST['nombre']);
    $categoria = trim($_POST['categoria']);
    $descripcion = trim($_POST['descripcion']);
    $precio_compra = floatval($_POST['precio_compra']);
    $precio_venta = floatval($_POST['precio_venta']);
    $stock = intval($_POST['stock']);
    $estado = "activo";

    // 🧩 Validaciones básicas
    if (empty($nombre) || $precio_compra <= 0 || $precio_venta <= 0) {
        echo json_encode(['success' => false, 'message' => 'Todos los campos obligatorios deben completarse correctamente.']);
        exit();
    }

    // 🚫 Verificar si el producto ya existe
    $check = $conexion->prepare("SELECT id_producto FROM productos WHERE nombre = ?");
    $check->bind_param("s", $nombre);
    $check->execute();
    $checkResult = $check->get_result();

    if ($checkResult->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'El producto ya está registrado.']);
        exit();
    }

    // 🔹 Insertar producto
    $stmt = $conexion->prepare("
        INSERT INTO productos (nombre, categoria, descripcion, precio_compra, precio_venta, stock, estado)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("sssddis", $nombre, $categoria, $descripcion, $precio_compra, $precio_venta, $stock, $estado);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Producto registrado correctamente.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al registrar el producto.']);
    }
    exit();
}

echo json_encode(['success' => false, 'message' => 'Solicitud inválida.']);
?>
