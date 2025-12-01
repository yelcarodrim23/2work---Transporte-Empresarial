<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2Work - Transporte Empresarial de Lujo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="public/assets/css/style.css">
</head>

<body>
    <?php include 'views/layout/header.php'; ?>

    <!-- Hero Slider -->
    <section id="hero-slider" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#hero-slider" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#hero-slider" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#hero-slider" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="public/assets/images/bus2.png" class="d-block w-100" alt="Bus de Lujo 1">
                <div class="carousel-caption">
                    <h1 class="display-3 fw-bold">Transporte Empresarial de Lujo</h1>
                    <p class="lead">Conectamos a tus colaboradores con comodidad y seguridad</p>
                    <a href="views/servicios.php" class="btn btn-primary btn-lg">Conocer Servicios</a>
                </div>
            </div>
            <div class="carousel-item">
                <img src="public/assets/images/bus1.png" class="d-block w-100" alt="Bus de Lujo 2">
                <div class="carousel-caption">
                    <h1 class="display-3 fw-bold">Flotilla Moderna</h1>
                    <p class="lead">Buses equipados con la última tecnología</p>
                    <a href="views/flotilla.php" class="btn btn-primary btn-lg">Ver Flotilla</a>
                </div>
            </div>
            <div class="carousel-item">
                <img src="public/assets/images/bus3.png" class="d-block w-100" alt="Bus de Lujo 3">
                <div class="carousel-caption">
                    <h1 class="display-3 fw-bold">Puntualidad Garantizada</h1>
                    <p class="lead">Rutas optimizadas para tu empresa</p>
                    <a href="views/registro.php" class="btn btn-primary btn-lg">Registrarse</a>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#hero-slider" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#hero-slider" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </section>

    <!-- Información General -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-4 mb-4">
                    <div class="feature-box">
                        <i class="bi bi-shield-check display-4 text-primary mb-3"></i>
                        <h3>Seguridad</h3>
                        <p>Conductores certificados y unidades con GPS en tiempo real</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-box">
                        <i class="bi bi-clock-history display-4 text-primary mb-3"></i>
                        <h3>Puntualidad</h3>
                        <p>Horarios precisos y rutas optimizadas para tu empresa</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-box">
                        <i class="bi bi-star-fill display-4 text-primary mb-3"></i>
                        <h3>Confort</h3>
                        <p>Asientos ergonómicos, aire acondicionado y WiFi gratuito</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Información de la Empresa -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2 class="display-5 mb-4">¿Quiénes Somos?</h2>
                    <p class="lead">2Work es la empresa líder en transporte empresarial de Costa Rica, especializada en
                        movilizar colaboradores de manera segura, cómoda y eficiente.</p>
                    <p>Con más de 10 años de experiencia, hemos desarrollado soluciones de transporte que se adaptan a
                        las necesidades de cada empresa, garantizando la satisfacción de colaboradores y empleadores.
                    </p>
                    <a href="views/acerca.php" class="btn btn-outline-primary">Conocer Más</a>
                </div>
                <div class="col-md-6">
                    <img src="public/assets/images/empresa3.png" class="img-fluid rounded shadow" alt="Nuestra Empresa">
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonios -->
    <section class="py-5 bg-primary text-white">
        <div class="container">
            <h2 class="text-center display-5 mb-5">Lo Que Dicen Nuestros Clientes</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card bg-white text-dark h-100">
                        <div class="card-body">
                            <div class="mb-3">
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                            </div>
                            <p class="card-text">"Excelente servicio. Mis colaboradores llegan puntuales y descansados
                                cada día. Muy recomendado."</p>
                            <div class="d-flex align-items-center mt-3">
                                <div>
                                    <h6 class="mb-0">María González</h6>
                                    <small class="text-muted">Gerente de RRHH, TechCorp</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card bg-white text-dark h-100">
                        <div class="card-body">
                            <div class="mb-3">
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                            </div>
                            <p class="card-text">"Los buses son muy cómodos y el servicio es impecable. Ya no me
                                preocupo por el tráfico."</p>
                            <div class="d-flex align-items-center mt-3">
                                <div>
                                    <h6 class="mb-0">Carlos Rodríguez</h6>
                                    <small class="text-muted">Usuario, GlobalSoft</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card bg-white text-dark h-100">
                        <div class="card-body">
                            <div class="mb-3">
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                            </div>
                            <p class="card-text">"Profesionalismo y calidad en cada viaje. La mejor inversión para
                                nuestra empresa."</p>
                            <div class="d-flex align-items-center mt-3">
                                <div>
                                    <h6 class="mb-0">Ana Martínez</h6>
                                    <small class="text-muted">Directora, InnovateLab</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-5 bg-light">
        <div class="container text-center">
            <h2 class="display-5 mb-4">¿Listo para Mejorar el Transporte de tus Colaboradores?</h2>
            <p class="lead mb-4">Únete a las empresas que confían en 2Work</p>
            <a href="views/registro.php" class="btn btn-primary btn-lg me-3">Registrarse Ahora</a>
            <a href="views/contacto.php" class="btn btn-outline-primary btn-lg">Contáctanos</a>
        </div>
    </section>

    <?php include 'views/layout/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>