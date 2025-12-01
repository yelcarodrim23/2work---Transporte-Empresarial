<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acerca de - 2Work</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../public/assets/css/style.css">
</head>

<body>
    <?php include 'layout/header.php'; ?>

    <!-- Hero Section -->
    <section class="bg-primary text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-4 fw-bold mb-3">Acerca de 2Work</h1>
                    <p class="lead">Líderes en transporte empresarial de Costa Rica</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Historia -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 mb-4">
                    <img src="../public/assets/images/empresa3.png" class="img-fluid rounded shadow" alt="2Work">
                </div>
                <div class="col-md-6">
                    <h2 class="mb-4">Nuestra Historia</h2>
                    <p>Fundada en 2014, <strong>2Work</strong> nació con la visión de transformar el transporte
                        empresarial en Costa Rica. Comenzamos con una pequeña flotilla de 5 autobuses y el sueño de
                        hacer que los colaboradores llegaran a sus trabajos de manera segura, cómoda y puntual.</p>
                    <p>Hoy, contamos con una flotilla moderna de más de 50 autobuses de lujo, equipados con la última
                        tecnología, y servimos a más de 100 empresas en todo el país.</p>
                    <p>Nuestro crecimiento ha sido impulsado por nuestro compromiso inquebrantable con la excelencia, la
                        innovación y la satisfacción de nuestros clientes.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Misión y Visión -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card h-100 border-0 shadow">
                        <div class="card-body p-5">
                            <div class="text-center mb-4">
                                <i class="bi bi-bullseye display-3 text-primary"></i>
                            </div>
                            <h3 class="text-center mb-4">Nuestra Misión</h3>
                            <p class="text-center">Proporcionar soluciones de transporte empresarial de clase mundial
                                que mejoren la calidad de vida de los colaboradores, optimicen los recursos de las
                                empresas y contribuyan a un entorno más sostenible, a través de un servicio seguro,
                                puntual y confortable.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card h-100 border-0 shadow">
                        <div class="card-body p-5">
                            <div class="text-center mb-4">
                                <i class="bi bi-binoculars display-3 text-primary"></i>
                            </div>
                            <h3 class="text-center mb-4">Nuestra Visión</h3>
                            <p class="text-center">Ser reconocidos como la empresa líder en transporte empresarial en
                                Centroamérica para el año 2030, expandiendo nuestros servicios a nuevos mercados y
                                estableciendo el estándar de excelencia en la industria del transporte corporativo.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Valores -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center display-5 mb-5">Nuestros Valores</h2>
            <div class="row">
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="text-center">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                            style="width: 80px; height: 80px;">
                            <i class="bi bi-shield-check fs-2"></i>
                        </div>
                        <h5>Seguridad</h5>
                        <p class="text-muted">La seguridad de nuestros pasajeros es nuestra prioridad número uno.</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="text-center">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                            style="width: 80px; height: 80px;">
                            <i class="bi bi-heart-fill fs-2"></i>
                        </div>
                        <h5>Compromiso</h5>
                        <p class="text-muted">Nos comprometemos con la excelencia en cada viaje.</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="text-center">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                            style="width: 80px; height: 80px;">
                            <i class="bi bi-lightbulb-fill fs-2"></i>
                        </div>
                        <h5>Innovación</h5>
                        <p class="text-muted">Adoptamos tecnología para mejorar continuamente.</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="text-center">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                            style="width: 80px; height: 80px;">
                            <i class="bi bi-leaf-fill fs-2"></i>
                        </div>
                        <h5>Sostenibilidad</h5>
                        <p class="text-muted">Cuidamos el medio ambiente en todas nuestras operaciones.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Estadísticas -->
    <section class="py-5 bg-primary text-white">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="mb-2">
                        <i class="bi bi-bus-front display-3"></i>
                    </div>
                    <h3 class="display-4 fw-bold">50+</h3>
                    <p class="lead">Autobuses de Lujo</p>
                </div>
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="mb-2">
                        <i class="bi bi-building display-3"></i>
                    </div>
                    <h3 class="display-4 fw-bold">100+</h3>
                    <p class="lead">Empresas Clientes</p>
                </div>
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="mb-2">
                        <i class="bi bi-people display-3"></i>
                    </div>
                    <h3 class="display-4 fw-bold">5000+</h3>
                    <p class="lead">Pasajeros Diarios</p>
                </div>
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="mb-2">
                        <i class="bi bi-calendar-check display-3"></i>
                    </div>
                    <h3 class="display-4 fw-bold">10+</h3>
                    <p class="lead">Años de Experiencia</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-5">
        <div class="container text-center">
            <h2 class="display-5 mb-4">¿Quieres Formar Parte de 2Work?</h2>
            <p class="lead mb-4">Contáctanos y descubre cómo podemos ayudar a tu empresa</p>
            <a href="contacto.php" class="btn btn-primary btn-lg">Contáctanos Ahora</a>
        </div>
    </section>

    <?php include 'layout/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>