<?php
session_start();

// Si ya está logueado, redirigir al inicio
if (isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php");
    exit();
}

require_once '../config/database.php';

$mensaje = '';
$tipo_mensaje = '';

// Mostrar mensaje de logout exitoso
if (isset($_GET['logout']) && $_GET['logout'] == 'success') {
    $mensaje = "Has cerrado sesión correctamente";
    $tipo_mensaje = "success";
}

// Mostrar mensaje de registro exitoso
if (isset($_SESSION['mensaje_registro'])) {
    $mensaje = $_SESSION['mensaje_registro'];
    $tipo_mensaje = "success";
    unset($_SESSION['mensaje_registro']);
}

// Procesar formulario de login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $identificacion = limpiar_dato($_POST['identificacion']);
    $contrasena = $_POST['contrasena'];
    
    // Validaciones
    if (empty($identificacion) || empty($contrasena)) {
        $mensaje = "Por favor completa todos los campos";
        $tipo_mensaje = "danger";
    } else {
        // Buscar usuario en la base de datos
        $sql = "SELECT * FROM usuarios WHERE identificacion = ? AND estado = 'activo'";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $identificacion);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        if ($resultado->num_rows == 1) {
            $usuario = $resultado->fetch_assoc();
            
            // Verificar contraseña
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
                
                // Redirigir según tipo de usuario
                if ($usuario['tipo_usuario'] == 'administrador') {
                    header("Location: admin/dashboard.php");
                } else {
                    header("Location: ../index.php");
                }
                exit();
            } else {
                $mensaje = "Contraseña incorrecta";
                $tipo_mensaje = "danger";
            }
        } else {
            $mensaje = "Usuario no encontrado o cuenta inactiva";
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
    <title>Iniciar Sesión - 2Work</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../public/assets/css/style.css">
    <style>
    .login-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .login-card {
        border-radius: 15px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
    }

    .login-header {
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
        color: white;
        padding: 2rem;
        border-radius: 15px 15px 0 0;
    }

    .form-control:focus {
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5">
                    <div class="card login-card border-0">
                        <div class="login-header text-center">
                            <i class="bi bi-bus-front-fill display-3 mb-3"></i>
                            <h2 class="mb-0">2Work</h2>
                            <p class="mb-0">Transporte Empresarial</p>
                        </div>
                        <div class="card-body p-5">
                            <h4 class="text-center mb-4">Iniciar Sesión</h4>

                            <?php if (!empty($mensaje)): ?>
                            <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible fade show"
                                role="alert">
                                <i
                                    class="bi bi-<?php echo $tipo_mensaje == 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill'; ?>"></i>
                                <?php echo $mensaje; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                            <?php endif; ?>

                            <form method="POST" action="" id="loginForm">
                                <div class="mb-3">
                                    <label for="identificacion" class="form-label">
                                        <i class="bi bi-person-badge"></i> Identificación
                                    </label>
                                    <input type="text" class="form-control form-control-lg" id="identificacion"
                                        name="identificacion" placeholder="Ingresa tu identificación" required
                                        autofocus>
                                </div>

                                <div class="mb-3">
                                    <label for="contrasena" class="form-label">
                                        <i class="bi bi-lock"></i> Contraseña
                                    </label>
                                    <div class="input-group">
                                        <input type="password" class="form-control form-control-lg" id="contrasena"
                                            name="contrasena" placeholder="Ingresa tu contraseña" required>
                                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                            <i class="bi bi-eye" id="eyeIcon"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="recordar">
                                    <label class="form-check-label" for="recordar">
                                        Recordar mi sesión
                                    </label>
                                </div>

                                <button type="submit" class="btn btn-primary btn-lg w-100 mb-3">
                                    <i class="bi bi-box-arrow-in-right"></i> Iniciar Sesión
                                </button>

                                <div class="text-center">
                                    <a href="recuperar_contrasena.php" class="text-decoration-none">
                                        ¿Olvidaste tu contraseña?
                                    </a>
                                </div>

                                <hr class="my-4">

                                <div class="text-center">
                                    <p class="mb-2">¿No tienes cuenta?</p>
                                    <a href="registro.php" class="btn btn-outline-primary w-100">
                                        <i class="bi bi-person-plus"></i> Crear cuenta nueva
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Credenciales de prueba -->
                    <div class="card mt-3 bg-info bg-opacity-10 border-info">
                        <div class="card-body text-center">
                            <small class="text-muted">
                                <strong>Credenciales de prueba:</strong><br>
                                Usuario: <code>admin</code> | Contraseña: <code>password</code>
                            </small>
                        </div>
                    </div>

                    <div class="text-center mt-3">
                        <a href="index.php" class="btn btn-outline-light">
                            <i class="bi bi-house"></i> Volver al inicio
                        </a>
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

    // Validación del formulario
    const form = document.getElementById('loginForm');
    form.addEventListener('submit', function(event) {
        const identificacion = document.getElementById('identificacion').value;
        const contrasena = document.getElementById('contrasena').value;

        if (identificacion.trim() === '' || contrasena.trim() === '') {
            event.preventDefault();
            alert('Por favor completa todos los campos');
        }
    });
    </script>
</body>

</html>