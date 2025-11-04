<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json; charset=UTF-8');

// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "inventario_qr");
if ($conexion->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Error de conexión a la base de datos.']);
    exit;
}

// Registrar nuevo usuario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);
    $password = $_POST['password'];

    // Validaciones
    if (empty($nombre) || empty($email) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Todos los campos obligatorios deben completarse.']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Correo electrónico inválido.']);
        exit;
    }

    if (
        strlen($password) < 8 ||
        !preg_match('/[A-Z]/', $password) ||
        !preg_match('/[a-z]/', $password) ||
        !preg_match('/[0-9]/', $password) ||
        !preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password)
    ) {
        echo json_encode(['success' => false, 'message' => 'La contraseña no cumple los requisitos de seguridad.']);
        exit;
    }

    // Verificar correo único
    $stmt = $conexion->prepare("SELECT id FROM usuario WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'El correo ya está registrado.']);
        exit;
    }

    // Asignar rol automáticamente
    $total = $conexion->query("SELECT COUNT(*) AS total FROM usuario")->fetch_assoc()['total'];
    $rolAsignado = ($total == 0) ? 1 : 2;
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $insert = $conexion->prepare("INSERT INTO usuario (nombre, email, telefono, password, id_rol, estado) VALUES (?, ?, ?, ?, ?, 'activo')");
    $insert->bind_param("ssssi", $nombre, $email, $telefono, $hash, $rolAsignado);

    if ($insert->execute()) {
        echo json_encode(['success' => true, 'message' => 'Registro exitoso. Ahora puedes iniciar sesión.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al registrar el usuario.']);
    }
    exit;
}
?>
