<?php
session_start();

// Si ya está logueado como admin, redirigir al dashboard
if (isset($_SESSION['usuario_id']) && $_SESSION['usuario_tipo'] == 'administrador') {
    header("Location: ./dashboard.php");
    exit();
}

require_once '../../config/database.php';

$mensaje = '';
$tipo_mensaje = '';

// Procesar login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $identificacion = limpiar_dato($_POST['identificacion']);
    $contrasena = $_POST['contrasena'];
    
    if (empty($identificacion) || empty($contrasena)) {
        $mensaje = "Por favor completa todos los campos";
        $tipo_mensaje = "danger";
    } else {
        // Buscar usuario administrador
        $sql = "SELECT * FROM usuarios WHERE identificacion = ? AND tipo_usuario = 'administrador' AND estado = 'activo'";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $identificacion);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        if ($resultado->num_rows == 1) {
            $usuario = $resultado->fetch_assoc();
            
            if (password_verify($contrasena, $usuario['contrasena'])) {
                // Login exitoso
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_identificacion'] = $usuario['identificacion'];
                $_SESSION['usuario_nombre'] = $usuario['nombre'] . ' ' . $usuario['primer_apellido'];
                $_SESSION['usuario_email'] = $usuario['email'];
                $_SESSION['usuario_tipo'] = $usuario['tipo_usuario'];
                
                // Actualizar última conexión
                $sql_update = "UPDATE usuarios SET ultima_conexion = NOW() WHERE id = ?";
                $stmt_update = $conn->prepare($sql_update);
                $stmt_update->bind_param("i", $usuario['id']);
                $stmt_update->execute();
                
                header("Location: ./dashboard.php");
                exit();
            } else {
                $mensaje = "Contraseña incorrecta";
                $tipo_mensaje = "danger";
            }
        } else {
            $mensaje = "Usuario no encontrado o no tiene permisos de administrador";
            $tipo_mensaje = "danger";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - 2Work</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .admin-card {
        border-radius: 15px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
    }

    .admin-header {
        background: linear-gradient(135deg, #dc3545 0%, #bd2130 100%);
        color: white;
        padding: 2rem;
        border-radius: 15px 15px 0 0;
    }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card admin-card border-0">
                    <div class="admin-header text-center">
                        <i class="bi bi-shield-lock-fill display-3 mb-3"></i>
                        <h2 class="mb-0">Panel Administrativo</h2>
                        <p class="mb-0">2Work</p>
                    </div>
                    <div class="card-body p-5">
                        <div class="alert alert-warning border-0">
                            <i class="bi bi-info-circle"></i>
                            <strong>Acceso restringido</strong><br>
                            Solo usuarios administradores
                        </div>

                        <?php if (!empty($mensaje)): ?>
                        <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible fade show">
                            <i
                                class="bi bi-<?php echo $tipo_mensaje == 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill'; ?>"></i>
                            <?php echo $mensaje; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="identificacion" class="form-label">
                                    <i class="bi bi-person-badge"></i> Identificación
                                </label>
                                <input type="text" class="form-control form-control-lg" id="identificacion"
                                    name="identificacion" placeholder="admin" required autofocus>
                            </div>

                            <div class="mb-3">
                                <label for="contrasena" class="form-label">
                                    <i class="bi bi-lock"></i> Contraseña
                                </label>
                                <div class="input-group">
                                    <input type="password" class="form-control form-control-lg" id="contrasena"
                                        name="contrasena" placeholder="••••••" required>
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        <i class="bi bi-eye" id="eyeIcon"></i>
                                    </button>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-danger btn-lg w-100 mb-3">
                                <i class="bi bi-box-arrow-in-right"></i> Acceder al Panel
                            </button>
                        </form>

                        <hr>

                        <div class="text-center">
                            <a href="../index.php" class="btn btn-outline-secondary w-100">
                                <i class="bi bi-house"></i> Volver al sitio público
                            </a>
                        </div>

                        <div class="card bg-light mt-3">
                            <div class="card-body text-center py-2">
                                <small class="text-muted">
                                    <strong>Credenciales de prueba:</strong><br>
                                    Usuario: <code>admin</code> | Contraseña: <code>password</code>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Mostrar/ocultar contraseña
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('contrasena');
    const eyeIcon = document.getElementById('eyeIcon');

    togglePassword.addEventListener('click', function() {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);

        if (type === 'password') {
            eyeIcon.classList.remove('bi-eye-slash');
            eyeIcon.classList.add('bi-eye');
        } else {
            eyeIcon.classList.remove('bi-eye');
            eyeIcon.classList.add('bi-eye-slash');
        }
    });
    </script>
</body>

</html>