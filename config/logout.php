<?php
// logout.php - Cerrar sesión del usuario
session_start();

// Destruir todas las variables de sesión
$_SESSION = array();

// Destruir la cookie de sesión si existe
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time()-42000, '/');
}

// Destruir la sesión
session_destroy();

// Redirigir al login con mensaje
header("Location: ../views/login.php?logout=success");
exit();
?>