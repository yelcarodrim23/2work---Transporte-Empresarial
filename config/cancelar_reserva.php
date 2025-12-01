<?php
session_start();

// Verificar que el usuario esté logueado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../views/login.php");
    exit();
}

require_once './database.php';

$usuario_id = $_SESSION['usuario_id'];
$reserva_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($reserva_id == 0) {
    $_SESSION['mensaje'] = "ID de reserva inválido";
    $_SESSION['tipo_mensaje'] = "danger";
    header("Location: ../views/reservas.php");
    exit();
}

// Verificar que la reserva pertenece al usuario y está activa
$sql_check = "SELECT * FROM reservas WHERE id = ? AND usuario_id = ? AND estado = 'activa'";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("ii", $reserva_id, $usuario_id);
$stmt_check->execute();
$resultado = $stmt_check->get_result();

if ($resultado->num_rows == 0) {
    $_SESSION['mensaje'] = "Reserva no encontrada o no se puede cancelar";
    $_SESSION['tipo_mensaje'] = "danger";
    header("Location: ../views/reservas.php");
    exit();
}

// Actualizar estado de la reserva
$sql_update = "UPDATE reservas SET estado = 'cancelada', fecha_fin = NOW() WHERE id = ?";
$stmt_update = $conn->prepare($sql_update);
$stmt_update->bind_param("i", $reserva_id);

if ($stmt_update->execute()) {
    $_SESSION['mensaje'] = "Reserva cancelada correctamente";
    $_SESSION['tipo_mensaje'] = "success";
} else {
    $_SESSION['mensaje'] = "Error al cancelar la reserva";
    $_SESSION['tipo_mensaje'] = "danger";
}

header("Location: ../views/reservas.php");
exit();
?>