<?php
session_start();
if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]["rol"] != 1) {
    header("Location: login.html");
    exit();
}

$conexion = new mysqli("localhost", "root", "", "inventario_qr");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Verificar si el usuario existe
    $usuario = $conexion->query("SELECT estado FROM usuario WHERE id = $id");
    if ($usuario->num_rows > 0) {
        $row = $usuario->fetch_assoc();
        $nuevoEstado = ($row['estado'] === 'activo') ? 'inactivo' : 'activo';

        // Cambiar el estado
        $update = $conexion->query("UPDATE usuario SET estado = '$nuevoEstado' WHERE id = $id");

        if ($update) {
            header("Location: usuarios.php?estado=cambiado");
            exit();
        } else {
            echo "❌ Error al cambiar el estado.";
        }
    } else {
        echo "⚠️ Usuario no encontrado.";
    }
} else {
    echo "ID no válido.";
}
?>
