<?php
session_start();
http_response_code(404);

$base_url2 = '/2work/views/';
$base_url = '/2work/';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página No Encontrada - 2Work</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .error-container {
        text-align: center;
        color: white;
    }

    .error-404 {
        font-size: 150px;
        font-weight: bold;
        line-height: 1;
        text-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        animation: float 3s ease-in-out infinite;
    }

    .bus-icon {
        font-size: 120px;
        animation: shake 2s ease-in-out infinite;
        display: inline-block;
    }

    @keyframes float {

        0%,
        100% {
            transform: translateY(0px);
        }

        50% {
            transform: translateY(-20px);
        }
    }

    @keyframes shake {

        0%,
        100% {
            transform: rotate(0deg);
        }

        25% {
            transform: rotate(-5deg);
        }

        75% {
            transform: rotate(5deg);
        }
    }

    .card-404 {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        padding: 3rem;
        max-width: 600px;
        margin: 0 auto;
    }

    .btn-home {
        padding: 12px 40px;
        font-size: 18px;
        border-radius: 50px;
        transition: all 0.3s;
    }

    .btn-home:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }

    .suggestions {
        text-align: left;
    }

    .suggestions a {
        color: #667eea;
        text-decoration: none;
        transition: all 0.3s;
    }

    .suggestions a:hover {
        color: #764ba2;
        padding-left: 5px;
    }
    </style>
</head>

<body>
    <div class="container">
        <div class="error-container">
            <div class="bus-icon mb-4">
                <i class="bi bi-bus-front-fill text-white"></i>
            </div>
            <div class="card-404">
                <h1 class="error-404 text-primary mb-4">404</h1>
                <h2 class="text-dark mb-3">¡Oops! Página no encontrada</h2>
                <p class="lead text-muted mb-4">
                    Parece que este bus tomó la ruta equivocada.
                    La página que buscas no existe o ha sido movida.
                </p>

                <div class="d-grid gap-3 d-md-flex justify-content-md-center mb-4">
                    <a href="<?php echo $base_url; ?>index.php" class="btn btn-primary btn-home">
                        <i class="bi bi-house-door"></i> Volver al Inicio
                    </a>
                    <button onclick="history.back()" class="btn btn-outline-secondary btn-home">
                        <i class="bi bi-arrow-left"></i> Página Anterior
                    </button>
                </div>

                <hr class="my-4">

                <div class="suggestions">
                    <h5 class="text-dark mb-3">
                        <i class="bi bi-signpost-2"></i> ¿Qué estabas buscando?
                    </h5>
                    <div class="row">
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="bi bi-chevron-right text-primary"></i>
                                    <a href="./index.php">Página Principal</a>
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-chevron-right text-primary"></i>
                                    <a href="<?php echo $base_url2; ?>servicios.php">Nuestros Servicios</a>
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-chevron-right text-primary"></i>
                                    <a href="<?php echo $base_url2; ?>flotilla.php">Ver Flotilla</a>
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-chevron-right text-primary"></i>
                                    <a href="<?php echo $base_url2; ?>acerca.php">Acerca de Nosotros</a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <?php if (isset($_SESSION['usuario_id'])): ?>
                                <li class="mb-2">
                                    <i class="bi bi-chevron-right text-primary"></i>
                                    <a href="<?php echo $base_url2; ?>reservas.php">Mis Reservas</a>
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-chevron-right text-primary"></i>
                                    <a href="<?php echo $base_url2; ?>perfil.php">Mi Perfil</a>
                                </li>
                                <?php else: ?>
                                <li class="mb-2">
                                    <i class="bi bi-chevron-right text-primary"></i>
                                    <a href="<?php echo $base_url2; ?>login.php">Iniciar Sesión</a>
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-chevron-right text-primary"></i>
                                    <a href="<?php echo $base_url2; ?>registro.php">Registrarse</a>
                                </li>
                                <?php endif; ?>
                                <li class="mb-2">
                                    <i class="bi bi-chevron-right text-primary"></i>
                                    <a href="<?php echo $base_url2; ?>contacto.php">Contáctanos</a>
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-chevron-right text-primary"></i>
                                    <a href="<?php echo $base_url2; ?>ubicacion.php">Ubicación</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="alert alert-info mt-4 mb-0">
                    <i class="bi bi-info-circle"></i>
                    <strong>Código de Error:</strong> 404 - Not Found<br>
                    <small class="text-muted">
                        Si crees que esto es un error, por favor
                        <a href="<?php echo $base_url2; ?>contacto.php" class="alert-link">contáctanos</a>.
                    </small>
                </div>
            </div>

            <div class="mt-4">
                <small class="text-white">
                    © <?php echo date('Y'); ?> 2Work - Transporte Empresarial
                </small>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Registrar error 404 en consola para debugging
    console.error('Error 404: Página no encontrada');
    console.log('URL solicitada:', window.location.href);
    console.log('Referrer:', document.referrer);
    </script>
</body>

</html>