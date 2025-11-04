<?php
header('Content-Type: application/json; charset=UTF-8');
session_start();

// 🔹 Verificar si es el administrador
if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]["rol"] != 1) {
    echo json_encode(['success' => false, 'message' => 'Acceso no autorizado.']);
    exit();
}

// 🔹 Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "inventario_qr");
if ($conexion->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Error de conexión a la base de datos.']);
    exit();
}

// 🔹 Procesar el formulario
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);
    $password = $_POST['password'];
    $id_rol = intval($_POST['id_rol']);
    $estado = "activo"; // ✅ Valor por defecto

    // Validaciones
    if (empty($nombre) || empty($email) || empty($password) || empty($id_rol)) {
        echo json_encode(['success' => false, 'message' => 'Todos los campos obligatorios deben completarse.']);
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Correo electrónico inválido.']);
        exit();
    }

    // Verificar si el correo ya está registrado
    $check = $conexion->prepare("SELECT id FROM usuario WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $checkResult = $check->get_result();

    if ($checkResult->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'El correo ya está registrado.']);
        exit();
    }

    // Crear usuario
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conexion->prepare("INSERT INTO usuario (nombre, email, telefono, password, id_rol, estado) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssis", $nombre, $email, $telefono, $hash, $id_rol, $estado);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Usuario creado correctamente.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al crear el usuario.']);
    }
    exit();
}

echo json_encode(['success' => false, 'message' => 'Solicitud inválida.']);
?>
