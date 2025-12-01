<?php
session_start();

// Verificar que el usuario esté logueado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../views/login.php");
    exit();
}

require_once '../config/database.php';

$mensaje = '';
$tipo_mensaje = '';

// Obtener datos actuales del usuario
$usuario_id = $_SESSION['usuario_id'];
$sql = "SELECT * FROM usuarios WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$resultado = $stmt->get_result();
$usuario = $resultado->fetch_assoc();

// Procesar actualización de perfil
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['actualizar_perfil'])) {
    $nombre = limpiar_dato($_POST['nombre']);
    $primer_apellido = limpiar_dato($_POST['primer_apellido']);
    $segundo_apellido = limpiar_dato($_POST['segundo_apellido']);
    $email = limpiar_dato($_POST['email']);
    $telefono = limpiar_dato($_POST['telefono']);
    
    // Validaciones
    $errores = [];
    
    if (empty($nombre)) {
        $errores[] = "El nombre es obligatorio";
    }
    
    if (empty($primer_apellido)) {
        $errores[] = "El primer apellido es obligatorio";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El email no es válido";
    } else {
        // Verificar que el email no esté en uso por otro usuario
        $sql_check = "SELECT id FROM usuarios WHERE email = ? AND id != ?";
        $stmt_check = $conn->prepare($sql_check);
        $stmt_check->bind_param("si", $email, $usuario_id);
        $stmt_check->execute();
        $resultado_check = $stmt_check->get_result();
        
        if ($resultado_check->num_rows > 0) {
            $errores[] = "Este email ya está en uso por otro usuario";
        }
    }
    
    if (empty($telefono)) {
        $errores[] = "El teléfono es obligatorio";
    }
    
    // Si no hay errores, actualizar
    if (empty($errores)) {
        $sql_update = "UPDATE usuarios SET nombre = ?, primer_apellido = ?, segundo_apellido = ?, email = ?, telefono = ? WHERE id = ?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param("sssssi", $nombre, $primer_apellido, $segundo_apellido, $email, $telefono, $usuario_id);
        
        if ($stmt_update->execute()) {
            // Actualizar variables de sesión
            $_SESSION['usuario_nombre'] = $nombre . ' ' . $primer_apellido;
            $_SESSION['usuario_email'] = $email;
            
            // Recargar datos del usuario
            $stmt->execute();
            $resultado = $stmt->get_result();
            $usuario = $resultado->fetch_assoc();
            
            $mensaje = "¡Perfil actualizado correctamente!";
            $tipo_mensaje = "success";
        } else {
            $mensaje = "Error al actualizar el perfil";
            $tipo_mensaje = "danger";
        }
    } else {
        $mensaje = implode("<br>", $errores);
        $tipo_mensaje = "danger";
    }
}

// Procesar cambio de contraseña
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cambiar_contrasena'])) {
    $contrasena_actual = $_POST['contrasena_actual'];
    $nueva_contrasena = $_POST['nueva_contrasena'];
    $confirmar_nueva = $_POST['confirmar_nueva'];
    
    $errores = [];
    
    // Verificar contraseña actual
    if (!password_verify($contrasena_actual, $usuario['contrasena'])) {
        $errores[] = "La contraseña actual es incorrecta";
    }
    
    if (strlen($nueva_contrasena) < 6) {
        $errores[] = "La nueva contraseña debe tener al menos 6 caracteres";
    }
    
    if ($nueva_contrasena !== $confirmar_nueva) {
        $errores[] = "Las contraseñas nuevas no coinciden";
    }
    
    if (empty($errores)) {
        $nueva_contrasena_hash = password_hash($nueva_contrasena, PASSWORD_DEFAULT);
        
        $sql_pass = "UPDATE usuarios SET contrasena = ? WHERE id = ?";
        $stmt_pass = $conn->prepare($sql_pass);
        $stmt_pass->bind_param("si", $nueva_contrasena_hash, $usuario_id);
        
        if ($stmt_pass->execute()) {
            $mensaje = "¡Contraseña actualizada correctamente!";
            $tipo_mensaje = "success";
        } else {
            $mensaje = "Error al actualizar la contraseña";
            $tipo_mensaje = "danger";
        }
    } else {
        $mensaje = implode("<br>", $errores);
        $tipo_mensaje = "danger";
    }
}

// Obtener estadísticas del usuario
$sql_reservas = "SELECT COUNT(*) as total FROM reservas WHERE usuario_id = ?";
$stmt_reservas = $conn->prepare($sql_reservas);
$stmt_reservas->bind_param("i", $usuario_id);
$stmt_reservas->execute();
$total_reservas = $stmt_reservas->get_result()->fetch_assoc()['total'];

$sql_activas = "SELECT COUNT(*) as total FROM reservas WHERE usuario_id = ? AND estado = 'activa'";
$stmt_activas = $conn->prepare($sql_activas);
$stmt_activas->bind_param("i", $usuario_id);
$stmt_activas->execute();
$reservas_activas = $stmt_activas->get_result()->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - 2Work</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../public/assets/css/style.css">
</head>

<body>
    <?php include 'layout/header.php'; ?>

    <!-- Hero Section -->
    <section class="bg-primary text-white py-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="mb-0">
                        <i class="bi bi-person-circle"></i> Mi Perfil
                    </h1>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <?php if (!empty($mensaje)): ?>
            <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible fade show" role="alert">
                <i
                    class="bi bi-<?php echo $tipo_mensaje == 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill'; ?>"></i>
                <?php echo $mensaje; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <div class="row">
                <!-- Sidebar con información del usuario -->
                <div class="col-lg-4 mb-4">
                    <!-- Card de perfil -->
                    <div class="card border-0 shadow mb-4">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center"
                                    style="width: 100px; height: 100px; font-size: 3rem;">
                                    <i class="bi bi-person-fill"></i>
                                </div>
                            </div>
                            <h4 class="mb-1">
                                <?php echo htmlspecialchars($usuario['nombre'] . ' ' . $usuario['primer_apellido']); ?>
                            </h4>
                            <p class="text-muted mb-2">
                                <i class="bi bi-envelope"></i> <?php echo htmlspecialchars($usuario['email']); ?>
                            </p>
                            <p class="text-muted mb-3">
                                <i class="bi bi-telephone"></i> <?php echo htmlspecialchars($usuario['telefono']); ?>
                            </p>
                            <span
                                class="badge bg-<?php echo $usuario['tipo_usuario'] == 'administrador' ? 'danger' : 'primary'; ?> mb-2">
                                <?php echo ucfirst($usuario['tipo_usuario']); ?>
                            </span>
                            <p class="text-muted small mb-0">
                                Miembro desde: <?php echo date('d/m/Y', strtotime($usuario['fecha_registro'])); ?>
                            </p>
                        </div>
                    </div>

                    <!-- Estadísticas -->
                    <div class="card border-0 shadow mb-4">
                        <div class="card-header bg-white">
                            <h5 class="mb-0"><i class="bi bi-graph-up"></i> Estadísticas</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-3">
                                <span><i class="bi bi-calendar-check text-primary"></i> Reservas totales:</span>
                                <strong><?php echo $total_reservas; ?></strong>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span><i class="bi bi-check-circle text-success"></i> Reservas activas:</span>
                                <strong><?php echo $reservas_activas; ?></strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span><i class="bi bi-clock-history text-info"></i> Última conexión:</span>
                                <strong>
                                    <?php 
                                    if ($usuario['ultima_conexion']) {
                                        echo date('d/m/Y H:i', strtotime($usuario['ultima_conexion']));
                                    } else {
                                        echo 'Primera vez';
                                    }
                                    ?>
                                </strong>
                            </div>
                        </div>
                    </div>

                    <!-- Acciones rápidas -->
                    <div class="card border-0 shadow">
                        <div class="card-header bg-white">
                            <h5 class="mb-0"><i class="bi bi-lightning-fill"></i> Acciones rápidas</h5>
                        </div>
                        <div class="card-body">
                            <a href="./reservas.php" class="btn btn-outline-primary w-100 mb-2">
                                <i class="bi bi-calendar-check"></i> Mis Reservas
                            </a>
                            <a href="./flotilla.php" class="btn btn-outline-primary w-100 mb-2">
                                <i class="bi bi-bus-front"></i> Ver Flotilla
                            </a>
                            <a href="./contacto.php" class="btn btn-outline-primary w-100">
                                <i class="bi bi-envelope"></i> Contactar Soporte
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Formularios de edición -->
                <div class="col-lg-8">
                    <!-- Editar información personal -->
                    <div class="card border-0 shadow mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="bi bi-person-gear"></i> Información Personal</h5>
                        </div>
                        <div class="card-body p-4">
                            <form method="POST" action="" id="formPerfil">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="identificacion" class="form-label">Identificación</label>
                                        <input type="text" class="form-control" id="identificacion"
                                            value="<?php echo htmlspecialchars($usuario['identificacion']); ?>"
                                            disabled>
                                        <small class="text-muted">No se puede modificar</small>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email *</label>
                                        <input type="email" class="form-control" id="email" name="email"
                                            value="<?php echo htmlspecialchars($usuario['email']); ?>" required>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="nombre" class="form-label">Nombre *</label>
                                        <input type="text" class="form-control" id="nombre" name="nombre"
                                            value="<?php echo htmlspecialchars($usuario['nombre']); ?>" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="primer_apellido" class="form-label">Primer apellido *</label>
                                        <input type="text" class="form-control" id="primer_apellido"
                                            name="primer_apellido"
                                            value="<?php echo htmlspecialchars($usuario['primer_apellido']); ?>"
                                            required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="segundo_apellido" class="form-label">Segundo apellido</label>
                                        <input type="text" class="form-control" id="segundo_apellido"
                                            name="segundo_apellido"
                                            value="<?php echo htmlspecialchars($usuario['segundo_apellido']); ?>">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="telefono" class="form-label">Teléfono *</label>
                                        <input type="tel" class="form-control" id="telefono" name="telefono"
                                            value="<?php echo htmlspecialchars($usuario['telefono']); ?>" required>
                                    </div>
                                </div>

                                <button type="submit" name="actualizar_perfil" class="btn btn-primary">
                                    <i class="bi bi-save"></i> Guardar Cambios
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Cambiar contraseña -->
                    <div class="card border-0 shadow mb-4">
                        <div class="card-header bg-warning">
                            <h5 class="mb-0"><i class="bi bi-shield-lock"></i> Cambiar Contraseña</h5>
                        </div>
                        <div class="card-body p-4">
                            <form method="POST" action="" id="formContrasena">
                                <div class="mb-3">
                                    <label for="contrasena_actual" class="form-label">Contraseña actual *</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="contrasena_actual"
                                            name="contrasena_actual" required>
                                        <button class="btn btn-outline-secondary" type="button" id="togglePass1">
                                            <i class="bi bi-eye" id="eyeIcon1"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="nueva_contrasena" class="form-label">Nueva contraseña *</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="nueva_contrasena"
                                                name="nueva_contrasena" minlength="6" required>
                                            <button class="btn btn-outline-secondary" type="button" id="togglePass2">
                                                <i class="bi bi-eye" id="eyeIcon2"></i>
                                            </button>
                                        </div>
                                        <small class="text-muted">Mínimo 6 caracteres</small>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="confirmar_nueva" class="form-label">Confirmar nueva contraseña
                                            *</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="confirmar_nueva"
                                                name="confirmar_nueva" required>
                                            <button class="btn btn-outline-secondary" type="button" id="togglePass3">
                                                <i class="bi bi-eye" id="eyeIcon3"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" name="cambiar_contrasena" class="btn btn-warning">
                                    <i class="bi bi-key"></i> Actualizar Contraseña
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Eliminar cuenta -->
                    <div class="card border-danger shadow">
                        <div class="card-header bg-danger text-white">
                            <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Zona de Peligro</h5>
                        </div>
                        <div class="card-body">
                            <p class="mb-3">Una vez que elimines tu cuenta, no hay vuelta atrás. Por favor, estás
                                seguro.</p>
                            <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal"
                                data-bs-target="#modalEliminar">
                                <i class="bi bi-trash"></i> Eliminar mi cuenta
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal de confirmación para eliminar cuenta -->
    <div class="modal fade" id="modalEliminar" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-exclamation-triangle"></i> Confirmar eliminación
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p><strong>¿Estás seguro de que deseas eliminar tu cuenta?</strong></p>
                    <p>Esta acción es irreversible y perderás:</p>
                    <ul>
                        <li>Todas tus reservas</li>
                        <li>Tu historial de viajes</li>
                        <li>Tus datos personales</li>
                    </ul>
                    <p class="text-danger mb-0">
                        <i class="bi bi-exclamation-circle"></i>
                        Esta acción no se puede deshacer.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <a href="../config/eliminar_cuenta.php" class="btn btn-danger">
                        <i class="bi bi-trash"></i> Sí, eliminar mi cuenta
                    </a>
                </div>
            </div>
        </div>
    </div>

    <?php include 'layout/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Función para mostrar/ocultar contraseñas
    function togglePassword(buttonId, inputId, iconId) {
        const button = document.getElementById(buttonId);
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);

        button.addEventListener('click', function() {
            const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);

            if (type === 'password') {
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            } else {
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            }
        });
    }

    togglePassword('togglePass1', 'contrasena_actual', 'eyeIcon1');
    togglePassword('togglePass2', 'nueva_contrasena', 'eyeIcon2');
    togglePassword('togglePass3', 'confirmar_nueva', 'eyeIcon3');

    // Validar que las contraseñas nuevas coincidan
    document.getElementById('formContrasena').addEventListener('submit', function(e) {
        const nueva = document.getElementById('nueva_contrasena').value;
        const confirmar = document.getElementById('confirmar_nueva').value;

        if (nueva !== confirmar) {
            e.preventDefault();
            alert('Las contraseñas nuevas no coinciden');
        }
    });
    </script>
</body>

</html>