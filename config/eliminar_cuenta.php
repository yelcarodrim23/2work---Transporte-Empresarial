<?php
session_start();

// Verificar que el usuario esté logueado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once './database.php';

$usuario_id = $_SESSION['usuario_id'];

// Iniciar transacción para eliminar todo relacionado
$conn->begin_transaction();

try {
    // No se puede eliminar un usuario administrador (protección)
    $sql_check = "SELECT tipo_usuario FROM usuarios WHERE id = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("i", $usuario_id);
    $stmt_check->execute();
    $tipo = $stmt_check->get_result()->fetch_assoc()['tipo_usuario'];
    
    if ($tipo == 'administrador') {
        throw new Exception("No se puede eliminar una cuenta de administrador");
    }
    
    // Eliminar reservas del usuario (por CASCADE se eliminan automáticamente)
    // Pero si quieres un control más específico:
    // $sql_reservas = "DELETE FROM reservas WHERE usuario_id = ?";
    // $stmt_reservas = $conn->prepare($sql_reservas);
    // $stmt_reservas->bind_param("i", $usuario_id);
    // $stmt_reservas->execute();
    
    // Eliminar usuario
    $sql_delete = "DELETE FROM usuarios WHERE id = ?";
    $stmt_delete = $conn->prepare($sql_delete);
    $stmt_delete->bind_param("i", $usuario_id);
    $stmt_delete->execute();
    
    // Confirmar transacción
    $conn->commit();
    
    // Destruir sesión
    session_destroy();
    
    // Redirigir al inicio con mensaje
    header("Location: ../index.php?cuenta_eliminada=1");
    exit();
    
} catch (Exception $e) {
    // Revertir cambios si hay error
    $conn->rollback();
    
    $_SESSION['mensaje_error'] = "Error al eliminar la cuenta: " . $e->getMessage();
    header("Location: ../views/perfil.php");
    exit();
}
?>