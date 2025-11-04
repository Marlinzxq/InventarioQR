<?php
header('Content-Type: application/json; charset=UTF-8');
session_start();

// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "inventario_qr");

if ($conexion->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Error de conexión a la base de datos.']);
    exit;
}

// Validar método POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Validaciones básicas
    if (empty($email) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Debes completar todos los campos.']);
        exit;
    }

    // Buscar usuario
    $stmt = $conexion->prepare("SELECT * FROM usuario WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Usuario no encontrado.']);
        exit;
    }

    $usuario = $resultado->fetch_assoc();

    // Verificar contraseña
    if (!password_verify($password, $usuario['password'])) {
        echo json_encode(['success' => false, 'message' => 'Contraseña incorrecta.']);
        exit;
    }

    // Verificar estado activo
    if ($usuario['estado'] !== 'activo') {
        echo json_encode(['success' => false, 'message' => 'Tu cuenta está inactiva. Contacta con el administrador.']);
        exit;
    }

    // Guardar datos de sesión
    $_SESSION['usuario'] = [
        'id' => $usuario['id'],
        'nombre' => $usuario['nombre'],
        'email' => $usuario['email'],
        'rol' => $usuario['id_rol']
    ];

    // Redirección según el rol
    $redirect = ($usuario['id_rol'] == 1)
        ? 'admin_panel.php'
        : 'empleado_panel.php';

    echo json_encode([
        'success' => true,
        'message' => 'Inicio de sesión exitoso.',
        'redirect' => $redirect
    ]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Solicitud inválida.']);
?>
