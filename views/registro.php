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

// Procesar formulario de registro
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Recoger y limpiar datos
    $identificacion = limpiar_dato($_POST['identificacion']);
    $contrasena = $_POST['contrasena'];
    $confirmar_contrasena = $_POST['confirmar_contrasena'];
    $nombre = limpiar_dato($_POST['nombre']);
    $primer_apellido = limpiar_dato($_POST['primer_apellido']);
    $segundo_apellido = limpiar_dato($_POST['segundo_apellido']);
    $email = limpiar_dato($_POST['email']);
    $telefono = limpiar_dato($_POST['telefono']);
    
    // Validaciones
    $errores = [];
    
    if (empty($identificacion)) {
        $errores[] = "La identificación es obligatoria";
    } elseif (usuario_existe($identificacion, 'identificacion')) {
        $errores[] = "Esta identificación ya está registrada";
    }
    
    if (empty($contrasena)) {
        $errores[] = "La contraseña es obligatoria";
    } elseif (strlen($contrasena) < 6) {
        $errores[] = "La contraseña debe tener al menos 6 caracteres";
    } elseif ($contrasena !== $confirmar_contrasena) {
        $errores[] = "Las contraseñas no coinciden";
    }
    
    if (empty($nombre)) {
        $errores[] = "El nombre es obligatorio";
    }
    
    if (empty($primer_apellido)) {
        $errores[] = "El primer apellido es obligatorio";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El email no es válido";
    } elseif (usuario_existe($email, 'email')) {
        $errores[] = "Este email ya está registrado";
    }
    
    if (empty($telefono)) {
        $errores[] = "El teléfono es obligatorio";
    }
    
    // Si no hay errores, registrar usuario
    if (empty($errores)) {
        // Encriptar contraseña
        $contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT);
        
        // Insertar en base de datos
        $sql = "INSERT INTO usuarios (identificacion, contrasena, nombre, primer_apellido, segundo_apellido, email, telefono) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssss", $identificacion, $contrasena_hash, $nombre, $primer_apellido, $segundo_apellido, $email, $telefono);
        
        if ($stmt->execute()) {
            // Registro exitoso
            $_SESSION['mensaje_registro'] = "¡Registro exitoso! Ya puedes iniciar sesión.";
            header("Location: ../views/login.php");
            exit();
        } else {
            $mensaje = "Error al registrar usuario: " . $conn->error;
            $tipo_mensaje = "danger";
        }
    } else {
        $mensaje = implode("<br>", $errores);
        $tipo_mensaje = "danger";
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - 2Work</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../public/assets/css/style.css">
</head>

<body>
    <?php include 'layout/header.php'; ?>

    <section class="py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card shadow border-0">
                        <div class="card-header bg-primary text-white py-4">
                            <h3 class="mb-0 text-center">
                                <i class="bi bi-person-plus-fill"></i> Crear Cuenta Nueva
                            </h3>
                        </div>
                        <div class="card-body p-4">
                            <?php if (!empty($mensaje)): ?>
                            <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible fade show"
                                role="alert">
                                <i
                                    class="bi bi-<?php echo $tipo_mensaje == 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill'; ?>"></i>
                                <?php echo $mensaje; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                            <?php endif; ?>

                            <form method="POST" action="" id="registroForm" novalidate>
                                <!-- Identificación y Contraseña -->
                                <h5 class="mb-3"><i class="bi bi-key"></i> Datos de acceso</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="identificacion" class="form-label">Identificación *</label>
                                        <input type="text" class="form-control" id="identificacion"
                                            name="identificacion" placeholder="Ej: 1-2345-6789" required>
                                        <small class="text-muted">Cédula o documento de identidad</small>
                                        <div class="invalid-feedback">
                                            La identificación es obligatoria
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Correo electrónico *</label>
                                        <input type="email" class="form-control" id="email" name="email"
                                            placeholder="tu-email@ejemplo.com" required>
                                        <div class="invalid-feedback">
                                            Ingresa un email válido
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="contrasena" class="form-label">Contraseña *</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="contrasena"
                                                name="contrasena" placeholder="Mínimo 6 caracteres" required
                                                minlength="6">
                                            <button class="btn btn-outline-secondary" type="button"
                                                id="togglePassword1">
                                                <i class="bi bi-eye" id="eyeIcon1"></i>
                                            </button>
                                        </div>
                                        <div class="invalid-feedback">
                                            La contraseña debe tener al menos 6 caracteres
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="confirmar_contrasena" class="form-label">Confirmar contraseña
                                            *</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="confirmar_contrasena"
                                                name="confirmar_contrasena" placeholder="Repite la contraseña" required>
                                            <button class="btn btn-outline-secondary" type="button"
                                                id="togglePassword2">
                                                <i class="bi bi-eye" id="eyeIcon2"></i>
                                            </button>
                                        </div>
                                        <div class="invalid-feedback">
                                            Las contraseñas deben coincidir
                                        </div>
                                    </div>
                                </div>

                                <hr class="my-4">

                                <!-- Datos Personales -->
                                <h5 class="mb-3"><i class="bi bi-person"></i> Datos personales</h5>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="nombre" class="form-label">Nombre *</label>
                                        <input type="text" class="form-control" id="nombre" name="nombre"
                                            placeholder="Ej: Juan" required>
                                        <div class="invalid-feedback">
                                            El nombre es obligatorio
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="primer_apellido" class="form-label">Primer apellido *</label>
                                        <input type="text" class="form-control" id="primer_apellido"
                                            name="primer_apellido" placeholder="Ej: Pérez" required>
                                        <div class="invalid-feedback">
                                            El primer apellido es obligatorio
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="segundo_apellido" class="form-label">Segundo apellido</label>
                                        <input type="text" class="form-control" id="segundo_apellido"
                                            name="segundo_apellido" placeholder="Ej: González">
                                        <small class="text-muted">Opcional</small>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="telefono" class="form-label">Teléfono *</label>
                                        <input type="tel" class="form-control" id="telefono" name="telefono"
                                            placeholder="Ej: 8888-7777" required>
                                        <div class="invalid-feedback">
                                            El teléfono es obligatorio
                                        </div>
                                    </div>
                                </div>

                                <hr class="my-4">

                                <!-- Términos y Condiciones -->
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="terminos" required>
                                    <label class="form-check-label" for="terminos">
                                        Acepto los <a href="terminos.php" target="_blank">términos y condiciones</a>
                                        y la <a href="privacidad.php" target="_blank">política de privacidad</a> *
                                    </label>
                                    <div class="invalid-feedback">
                                        Debes aceptar los términos y condiciones
                                    </div>
                                </div>

                                <div class="form-check mb-4">
                                    <input class="form-check-input" type="checkbox" id="notificaciones">
                                    <label class="form-check-label" for="notificaciones">
                                        Deseo recibir notificaciones sobre ofertas y promociones
                                    </label>
                                </div>

                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="bi bi-check-circle"></i> Registrarme
                                    </button>
                                </div>

                                <div class="text-center mt-3">
                                    <p class="mb-0">¿Ya tienes cuenta?
                                        <a href="login.php" class="text-decoration-none">Iniciar sesión</a>
                                    </p>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'layout/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Validación del formulario
    (function() {
        'use strict';
        const form = document.getElementById('registroForm');

        form.addEventListener('submit', function(event) {
            const contrasena = document.getElementById('contrasena').value;
            const confirmar = document.getElementById('confirmar_contrasena').value;

            if (contrasena !== confirmar) {
                event.preventDefault();
                event.stopPropagation();
                document.getElementById('confirmar_contrasena').setCustomValidity(
                    'Las contraseñas no coinciden');
            } else {
                document.getElementById('confirmar_contrasena').setCustomValidity('');
            }

            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }

            form.classList.add('was-validated');
        }, false);
    })();

    // Mostrar/ocultar contraseñas
    function togglePasswordVisibility(buttonId, inputId, iconId) {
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

    togglePasswordVisibility('togglePassword1', 'contrasena', 'eyeIcon1');
    togglePasswordVisibility('togglePassword2', 'confirmar_contrasena', 'eyeIcon2');

    // Verificar que las contraseñas coincidan en tiempo real
    document.getElementById('confirmar_contrasena').addEventListener('input', function() {
        const contrasena = document.getElementById('contrasena').value;
        const confirmar = this.value;

        if (contrasena !== confirmar && confirmar.length > 0) {
            this.setCustomValidity('Las contraseñas no coinciden');
        } else {
            this.setCustomValidity('');
        }
    });
    </script>
</body>

</html>