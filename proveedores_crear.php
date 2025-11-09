<?php
header('Content-Type: application/json; charset=UTF-8');
session_start();

$response = ["success" => false, "message" => "Error desconocido."];

// ✅ Verificar sesión y rol
if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]["rol"] != 1) {
    $response["message"] = "Acceso denegado (sin permisos).";
    echo json_encode($response);
    exit();
}

// ✅ Conectar base de datos
$conexion = new mysqli("localhost", "root", "", "inventario_qr");
if ($conexion->connect_error) {
    $response["message"] = "Error de conexión: " . $conexion->connect_error;
    echo json_encode($response);
    exit();
}

// ✅ Validar datos recibidos
$nombre = trim($_POST["nombre"] ?? '');
$nit = trim($_POST["nit"] ?? '');
$telefono = trim($_POST["telefono"] ?? '');
$email = trim($_POST["email"] ?? '');

if (empty($nombre) || empty($nit)) {
    $response["message"] = "Los campos Nombre y NIT son obligatorios.";
    echo json_encode($response);
    exit();
}

// ✅ Validar correo
if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $response["message"] = "El formato del correo no es válido.";
    echo json_encode($response);
    exit();
}

// ✅ Verificar duplicados
$check = $conexion->prepare("SELECT id_proveedor FROM proveedor WHERE nit = ? OR email = ?");
if (!$check) {
    $response["message"] = "Error en prepare (check): " . $conexion->error;
    echo json_encode($response);
    exit();
}
$check->bind_param("ss", $nit, $email);
$check->execute();
$result = $check->get_result();

if ($result && $result->num_rows > 0) {
    $response["message"] = "El NIT o correo ya existe.";
    echo json_encode($response);
    exit();
}

// ✅ Insertar proveedor
$stmt = $conexion->prepare("INSERT INTO proveedor (nombre, nit, telefono, email, estado) VALUES (?, ?, ?, ?, 'activo')");
if (!$stmt) {
    $response["message"] = "Error en prepare (insert): " . $conexion->error;
    echo json_encode($response);
    exit();
}

$stmt->bind_param("ssss", $nombre, $nit, $telefono, $email);

if ($stmt->execute()) {
    $response = ["success" => true, "message" => "Proveedor registrado correctamente."];
} else {
    $response["message"] = "Error al registrar proveedor: " . $stmt->error;
}

$stmt->close();
$conexion->close();
echo json_encode($response);
?>
