<?php
// admin/auth.php - Verificar que el usuario sea administrador

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ./index.php");
    exit();
}

if ($_SESSION['usuario_tipo'] != 'administrador') {
    header("Location: ../../index.php");
    exit();
}
?>