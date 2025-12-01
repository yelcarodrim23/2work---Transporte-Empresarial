<?php
// config/database.php - Configuración de conexión a MySQL

// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '2310');  
define('DB_NAME', '2work_db');

// Crear conexión
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Establecer charset UTF-8
$conn->set_charset("utf8mb4");

// Función para limpiar datos de entrada
function limpiar_dato($dato) {
    global $conn;
    $dato = trim($dato);
    $dato = stripslashes($dato);
    $dato = htmlspecialchars($dato);
    return $conn->real_escape_string($dato);
}

// Función para verificar si un usuario existe
function usuario_existe($identificacion, $campo = 'identificacion') {
    global $conn;
    $identificacion = limpiar_dato($identificacion);
    $sql = "SELECT id FROM usuarios WHERE $campo = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $identificacion);
    $stmt->execute();
    $resultado = $stmt->get_result();
    return $resultado->num_rows > 0;
}


// Función para obtener datos de usuario
function obtener_usuario($identificacion) {
    global $conn;
    $identificacion = limpiar_dato($identificacion);
    $sql = "SELECT * FROM usuarios WHERE identificacion = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $identificacion);
    $stmt->execute();
    $resultado = $stmt->get_result();
    return $resultado->fetch_assoc();
}
?>