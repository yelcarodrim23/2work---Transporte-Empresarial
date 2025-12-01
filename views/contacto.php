<?php
session_start();
require_once '../config/email_config.php';

// Variables para mensajes
$mensaje = '';
$tipo_mensaje = '';

// Procesar formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validar y limpiar datos
    $nombre = htmlspecialchars(trim($_POST['nombre']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $telefono = htmlspecialchars(trim($_POST['telefono']));
    $asunto = htmlspecialchars(trim($_POST['asunto']));
    $mensaje_usuario = htmlspecialchars(trim($_POST['mensaje']));
    $calificacion = isset($_POST['calificacion']) ? intval($_POST['calificacion']) : 0;
    
    // Validaciones
    $errores = [];
    
    if (empty($nombre)) {
        $errores[] = "El nombre es obligatorio";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El email no es válido";
    }
    
    if (empty($telefono)) {
        $errores[] = "El teléfono es obligatorio";
    }
    
    if (empty($asunto)) {
        $errores[] = "El asunto es obligatorio";
    }
    
    if (empty($mensaje_usuario)) {
        $errores[] = "El mensaje es obligatorio";
    }
    
    // Si no hay errores, enviar emails
    if (empty($errores)) {
        // Email para la empresa
        $destinatario_empresa = "empresa.2work@gmail.com"; // Cambia por tu email real
        $asunto_email = "Contacto desde Web - " . $asunto;
        
        // Construir mensaje para la empresa
        $mensaje_empresa = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #0d6efd; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f8f9fa; }
                .info-row { margin-bottom: 15px; }
                .label { font-weight: bold; color: #333; }
                .rating { color: #ffc107; font-size: 20px; }
                .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>Nuevo Mensaje de Contacto - 2Work</h2>
                </div>
                <div class='content'>
                    <div class='info-row'>
                        <span class='label'>Nombre:</span> {$nombre}
                    </div>
                    <div class='info-row'>
                        <span class='label'>Email:</span> {$email}
                    </div>
                    <div class='info-row'>
                        <span class='label'>Teléfono:</span> {$telefono}
                    </div>
                    <div class='info-row'>
                        <span class='label'>Asunto:</span> {$asunto}
                    </div>
                    <div class='info-row'>
                        <span class='label'>Calificación del sitio:</span> 
                        <span class='rating'>" . str_repeat('★', $calificacion) . str_repeat('☆', 5 - $calificacion) . "</span>
                    </div>
                    <div class='info-row'>
                        <span class='label'>Mensaje:</span><br>
                        <p style='background-color: white; padding: 15px; border-left: 4px solid #0d6efd;'>
                            {$mensaje_usuario}
                        </p>
                    </div>
                    <div class='info-row'>
                        <span class='label'>Fecha:</span> " . date('d/m/Y H:i:s') . "
                    </div>
                </div>
                <div class='footer'>
                    <p>Este mensaje fue enviado desde el formulario de contacto de 2Work</p>
                    <p>© " . date('Y') . " 2Work - Todos los derechos reservados</p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        // Intentar enviar emails
        $email_empresa_enviado = enviarEmail($destinatario_empresa, $asunto_email, $mensaje_empresa, $email);
        $email_usuario_enviado = enviarConfirmacionUsuario($email, $nombre);
        
        if ($email_empresa_enviado && $email_usuario_enviado) {
            $mensaje = "¡Gracias por contactarnos! Tu mensaje ha sido enviado correctamente. Te responderemos pronto. Revisa tu email para ver la confirmación.";
            $tipo_mensaje = "success";
            
            // Limpiar variables después de enviar
            $nombre = $email = $telefono = $asunto = $mensaje_usuario = '';
            $calificacion = 0;
        } else if ($email_empresa_enviado) {
            $mensaje = "Tu mensaje ha sido enviado correctamente, pero hubo un problema al enviar la confirmación a tu email.";
            $tipo_mensaje = "warning";
        } else {
            $mensaje = "Hubo un problema al enviar el email. Por favor, intenta nuevamente o contáctanos por teléfono.";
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
    <title>Contacto - 2Work</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../public/assets/css/style.css">
    <style>
    .rating-stars {
        font-size: 2rem;
        color: #ddd;
        cursor: pointer;
    }

    .rating-stars input[type="radio"] {
        display: none;
    }

    .rating-stars label {
        cursor: pointer;
        transition: color 0.2s;
    }

    .rating-stars input[type="radio"]:checked~label,
    .rating-stars label:hover,
    .rating-stars label:hover~label {
        color: #ffc107;
    }

    .contact-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin: 0 auto 15px;
    }
    </style>
</head>

<body>
    <?php include 'layout/header.php'; ?>

    <!-- Hero Section -->
    <section class="bg-primary text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-4 fw-bold mb-3">Contáctanos</h1>
                    <p class="lead">Estamos aquí para ayudarte. Envíanos tu consulta o evaluación.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Formulario de Contacto -->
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
                <!-- Formulario -->
                <div class="col-lg-8 mb-4">
                    <div class="card border-0 shadow">
                        <div class="card-body p-4">
                            <h3 class="mb-4">
                                <i class="bi bi-envelope-fill text-primary"></i> Envíanos un mensaje
                            </h3>
                            <form method="POST" action="" id="contactForm" novalidate>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="nombre" class="form-label">Nombre completo *</label>
                                        <input type="text" class="form-control" id="nombre" name="nombre"
                                            value="<?php echo isset($nombre) ? $nombre : ''; ?>" required>
                                        <div class="invalid-feedback">
                                            Por favor ingresa tu nombre completo
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Correo electrónico *</label>
                                        <input type="email" class="form-control" id="email" name="email"
                                            value="<?php echo isset($email) ? $email : ''; ?>" required>
                                        <div class="invalid-feedback">
                                            Por favor ingresa un email válido
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="telefono" class="form-label">Teléfono *</label>
                                        <input type="tel" class="form-control" id="telefono" name="telefono"
                                            placeholder="8888-7777"
                                            value="<?php echo isset($telefono) ? $telefono : ''; ?>" required>
                                        <div class="invalid-feedback">
                                            Por favor ingresa tu teléfono
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="asunto" class="form-label">Asunto *</label>
                                        <select class="form-select" id="asunto" name="asunto" required>
                                            <option value="">Selecciona un asunto</option>
                                            <option value="Información general">Información general</option>
                                            <option value="Cotización">Solicitar cotización</option>
                                            <option value="Reservación">Consulta sobre reservación</option>
                                            <option value="Soporte técnico">Soporte técnico</option>
                                            <option value="Sugerencia">Sugerencia</option>
                                            <option value="Queja">Queja o reclamo</option>
                                            <option value="Otro">Otro</option>
                                        </select>
                                        <div class="invalid-feedback">
                                            Por favor selecciona un asunto
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="mensaje" class="form-label">Mensaje *</label>
                                    <textarea class="form-control" id="mensaje" name="mensaje" rows="5"
                                        placeholder="Escribe tu mensaje aquí..."
                                        required><?php echo isset($mensaje_usuario) ? $mensaje_usuario : ''; ?></textarea>
                                    <div class="invalid-feedback">
                                        Por favor escribe tu mensaje
                                    </div>
                                </div>

                                <!-- Calificación del sitio -->
                                <div class="mb-4">
                                    <label class="form-label d-block">¿Cómo calificarías tu experiencia en nuestro
                                        sitio?</label>
                                    <div class="rating-stars" id="rating">
                                        <input type="radio" name="calificacion" value="5" id="star5">
                                        <label for="star5">★</label>
                                        <input type="radio" name="calificacion" value="4" id="star4">
                                        <label for="star4">★</label>
                                        <input type="radio" name="calificacion" value="3" id="star3">
                                        <label for="star3">★</label>
                                        <input type="radio" name="calificacion" value="2" id="star2">
                                        <label for="star2">★</label>
                                        <input type="radio" name="calificacion" value="1" id="star1">
                                        <label for="star1">★</label>
                                    </div>
                                    <small class="text-muted">Opcional - Ayúdanos a mejorar</small>
                                </div>

                                <div class="form-check mb-4">
                                    <input class="form-check-input" type="checkbox" id="acepto" required>
                                    <label class="form-check-label" for="acepto">
                                        Acepto la <a href="privacidad.php" target="_blank">política de privacidad</a>
                                        y el tratamiento de mis datos personales *
                                    </label>
                                    <div class="invalid-feedback">
                                        Debes aceptar la política de privacidad
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-send-fill"></i> Enviar Mensaje
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Información de Contacto -->
                <div class="col-lg-4">
                    <!-- Contacto Directo -->
                    <div class="card border-0 shadow mb-4">
                        <div class="card-body text-center p-4">
                            <div class="contact-icon bg-primary text-white">
                                <i class="bi bi-telephone-fill"></i>
                            </div>
                            <h5>Llámanos</h5>
                            <p class="mb-1"><strong>+506 7075-5451</strong></p>
                            <small class="text-muted">Lun-Vie: 6am-8pm</small>
                        </div>
                    </div>

                    <div class="card border-0 shadow mb-4">
                        <div class="card-body text-center p-4">
                            <div class="contact-icon bg-success text-white">
                                <i class="bi bi-whatsapp"></i>
                            </div>
                            <h5>WhatsApp</h5>
                            <p class="mb-1">
                                <a href="https://wa.me/50670755451" target="_blank" class="text-decoration-none">
                                    <strong>+506 7075-5451</strong>
                                </a>
                            </p>
                            <small class="text-muted">Atención 24/7</small>
                        </div>
                    </div>

                    <div class="card border-0 shadow mb-4">
                        <div class="card-body text-center p-4">
                            <div class="contact-icon bg-danger text-white">
                                <i class="bi bi-envelope-fill"></i>
                            </div>
                            <h5>Email</h5>
                            <p class="mb-1">
                                <a href="mailto:empresa.2work@gmail.com" class="text-decoration-none">
                                    <strong>empresa.2work@gmail.com</strong>
                                </a>
                            </p>
                            <small class="text-muted">Respuesta en 24hrs</small>
                        </div>
                    </div>

                    <div class="card border-0 shadow">
                        <div class="card-body text-center p-4">
                            <div class="contact-icon bg-info text-white">
                                <i class="bi bi-geo-alt-fill"></i>
                            </div>
                            <h5>Visítanos</h5>
                            <p class="mb-1">La Uruca, San José</p>
                            <small class="text-muted">200m norte del TSE</small>
                            <div class="mt-3">
                                <a href="./ubicacion.php" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-map"></i> Ver Mapa
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Preguntas Frecuentes -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Preguntas Frecuentes</h2>
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="accordion" id="accordionFAQ">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq1">
                                    ¿Cuál es el tiempo de respuesta?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#accordionFAQ">
                                <div class="accordion-body">
                                    Respondemos todos los mensajes en un máximo de 24 horas hábiles. Para consultas
                                    urgentes,
                                    te recomendamos contactarnos por teléfono o WhatsApp.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq2">
                                    ¿Cómo solicito una cotización?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                <div class="accordion-body">
                                    Puedes solicitar una cotización a través de este formulario seleccionando "Solicitar
                                    cotización"
                                    como asunto, o llamando directamente a nuestras oficinas. Necesitaremos conocer la
                                    ruta,
                                    cantidad de pasajeros y frecuencia del servicio.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq3">
                                    ¿Puedo modificar una reservación?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                <div class="accordion-body">
                                    Sí, las reservaciones pueden modificarse hasta 48 horas antes del servicio sin costo
                                    adicional.
                                    Puedes hacerlo desde tu perfil de usuario o contactándonos directamente.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq4">
                                    ¿Ofrecen servicio los fines de semana?
                                </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                <div class="accordion-body">
                                    Sí, ofrecemos servicio los 7 días de la semana. Los horarios y tarifas pueden variar
                                    para servicios en fines de semana y feriados. Contáctanos para más información.
                                </div>
                            </div>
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
        const form = document.getElementById('contactForm');

        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    })();

    // Sistema de calificación con estrellas
    const stars = document.querySelectorAll('.rating-stars label');
    stars.forEach(star => {
        star.addEventListener('click', function() {
            const rating = this.previousElementSibling.value;
            console.log('Calificación seleccionada:', rating);
        });
    });
    </script>
</body>

</html>