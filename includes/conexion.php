<?php
// Datos de conexión a la base de datos
$host = "localhost";       // Servidor
$usuario = "root";         // Usuario de MySQL (por defecto en XAMPP)
$clave = "";               // Contraseña (vacía si no la cambiaste)
$bd = "inventario_qr";     // Nombre de la base de datos

// Crear conexión
$conexion = new mysqli($host, $usuario, $clave, $bd);

// Verificar conexión
if ($conexion->connect_error) {
    die("❌ Error al conectar con la base de datos: " . $conexion->connect_error);
} else {
    // Puedes dejar esto comentado si no quieres que muestre nada
    // echo "✅ Conexión exitosa a la base de datos";
}
?>
