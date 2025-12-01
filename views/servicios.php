<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servicios - 2Work</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../public/assets/css/style.css">
</head>

<body>
    <?php include '../views/layout/header.php'; ?>

    <!-- Hero Section -->
    <section class="bg-primary text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-4 fw-bold mb-3">Nuestros Servicios</h1>
                    <p class="lead">Soluciones de transporte diseñadas para tu empresa</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Servicios Principales -->
    <section class="py-5" id="transporte">
        <div class="container">
            <div class="row align-items-center mb-5">
                <div class="col-md-6 mb-4">
                    <img src="../public/assets/images/transporte-diario.png" class="img-fluid rounded shadow"
                        alt="Transporte Diario">
                </div>
                <div class="col-md-6">
                    <div class="badge bg-primary mb-3">Servicio Principal</div>
                    <h2 class="mb-4">Transporte Diario Corporativo</h2>
                    <p class="lead">Movilizamos a tus colaboradores de manera eficiente, segura y puntual todos los
                        días.</p>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <strong>Rutas Personalizadas:</strong> Diseñamos rutas específicas según las necesidades de
                            tu empresa
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <strong>Horarios Flexibles:</strong> Adaptamos los horarios a los turnos de tu empresa
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <strong>Conductores Profesionales:</strong> Personal capacitado y con experiencia
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <strong>Rastreo GPS:</strong> Monitoreo en tiempo real de todas las unidades
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light" id="mensual">
        <div class="container">
            <div class="row align-items-center mb-5">
                <div class="col-md-6 order-md-2 mb-4">
                    <img src="../public/assets/images/pases-mensuales.png" class="img-fluid rounded shadow"
                        alt="Pases Mensuales">
                </div>
                <div class="col-md-6 order-md-1">
                    <div class="badge bg-success mb-3">Más Popular</div>
                    <h2 class="mb-4">Pases Mensuales</h2>
                    <p class="lead">La solución más económica y conveniente para tus colaboradores.</p>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <strong>Viajes Ilimitados:</strong> Uso sin restricciones durante todo el mes
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <strong>Mejor Precio:</strong> Ahorro significativo vs. viajes individuales
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <strong>Renovación Automática:</strong> Opción de renovación mensual automática
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <strong>Prioridad de Reserva:</strong> Los usuarios con pase mensual tienen prioridad
                        </li>
                    </ul>
                    <a href="menu.php" class="btn btn-primary btn-lg">Ver Opciones de Pases</a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5" id="especial">
        <div class="container">
            <div class="row align-items-center mb-5">
                <div class="col-md-6 mb-4">
                    <img src="../public/assets/images/viajes-especiales2.png" class="img-fluid rounded shadow"
                        alt="Viajes Especiales">
                </div>
                <div class="col-md-6">
                    <div class="badge bg-warning mb-3">Premium</div>
                    <h2 class="mb-4">Viajes Especiales</h2>
                    <p class="lead">Transporte para eventos corporativos, capacitaciones y reuniones especiales.</p>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <strong>Eventos Corporativos:</strong> Congresos, seminarios y convenciones
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <strong>Team Building:</strong> Actividades recreativas y de integración
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <strong>Traslados Aeropuerto:</strong> Servicio de transporte desde y hacia aeropuertos
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <strong>Servicio VIP:</strong> Autobuses de lujo con amenidades premium
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Características Adicionales -->
    <section class="py-5 bg-light" id="rastreo">
        <div class="container">
            <h2 class="text-center display-5 mb-5">Características de Nuestro Servicio</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow">
                        <div class="card-body text-center p-4">
                            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                style="width: 80px; height: 80px;">
                                <i class="bi bi-geo-alt-fill fs-2"></i>
                            </div>
                            <h5 class="card-title">Rastreo GPS en Tiempo Real</h5>
                            <p class="card-text">Monitorea la ubicación exacta de cada autobús en tiempo real a través
                                de nuestra plataforma web.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow">
                        <div class="card-body text-center p-4">
                            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                style="width: 80px; height: 80px;">
                                <i class="bi bi-wifi fs-2"></i>
                            </div>
                            <h5 class="card-title">WiFi Gratuito</h5>
                            <p class="card-text">Conexión a internet de alta velocidad disponible en todos nuestros
                                autobuses sin costo adicional.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow">
                        <div class="card-body text-center p-4">
                            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                style="width: 80px; height: 80px;">
                                <i class="bi bi-snow2 fs-2"></i>
                            </div>
                            <h5 class="card-title">Aire Acondicionado</h5>
                            <p class="card-text">Sistema de climatización de última generación para garantizar tu
                                comodidad en todo momento.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow">
                        <div class="card-body text-center p-4">
                            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                style="width: 80px; height: 80px;">
                                <i class="bi bi-usb-symbol fs-2"></i>
                            </div>
                            <h5 class="card-title">Puertos USB</h5>
                            <p class="card-text">Carga tus dispositivos durante el viaje con puertos USB disponibles en
                                cada asiento.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow">
                        <div class="card-body text-center p-4">
                            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                style="width: 80px; height: 80px;">
                                <i class="bi bi-person-wheelchair fs-2"></i>
                            </div>
                            <h5 class="card-title">Accesibilidad</h5>
                            <p class="card-text">Autobuses adaptados para personas con movilidad reducida y espacios
                                para sillas de ruedas.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow">
                        <div class="card-body text-center p-4">
                            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                style="width: 80px; height: 80px;">
                                <i class="bi bi-headset fs-2"></i>
                            </div>
                            <h5 class="card-title">Soporte 24/7</h5>
                            <p class="card-text">Atención al cliente disponible las 24 horas del día, los 7 días de la
                                semana.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Planes y Precios -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center display-5 mb-5">Planes y Precios</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow">
                        <div class="card-header bg-white border-0 pt-4">
                            <h4 class="text-center">Plan Básico</h4>
                            <div class="text-center">
                                <span class="display-4 fw-bold">₡25,000</span>
                                <span class="text-muted">/mes</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="bi bi-check text-success me-2"></i>Viajes ilimitados</li>
                                <li class="mb-2"><i class="bi bi-check text-success me-2"></i>1 ruta fija</li>
                                <li class="mb-2"><i class="bi bi-check text-success me-2"></i>WiFi gratuito</li>
                                <li class="mb-2"><i class="bi bi-check text-success me-2"></i>Rastreo GPS</li>
                                <li class="mb-2"><i class="bi bi-x text-muted me-2"></i>Cambio de rutas</li>
                            </ul>
                        </div>
                        <div class="card-footer bg-white border-0 pb-4">
                            <a href="registro.php" class="btn btn-outline-primary w-100">Seleccionar Plan</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-primary border-2 shadow-lg">
                        <div class="card-header bg-primary text-white border-0 pt-4">
                            <div class="badge bg-warning text-dark mb-2">Más Popular</div>
                            <h4 class="text-center">Plan Premium</h4>
                            <div class="text-center">
                                <span class="display-4 fw-bold">₡40,000</span>
                                <span>/mes</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="bi bi-check text-success me-2"></i>Viajes ilimitados</li>
                                <li class="mb-2"><i class="bi bi-check text-success me-2"></i>Rutas flexibles</li>
                                <li class="mb-2"><i class="bi bi-check text-success me-2"></i>WiFi de alta velocidad
                                </li>
                                <li class="mb-2"><i class="bi bi-check text-success me-2"></i>Rastreo GPS</li>
                                <li class="mb-2"><i class="bi bi-check text-success me-2"></i>Prioridad de reserva</li>
                            </ul>
                        </div>
                        <div class="card-footer bg-white border-0 pb-4">
                            <a href="registro.php" class="btn btn-primary w-100">Seleccionar Plan</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow">
                        <div class="card-header bg-white border-0 pt-4">
                            <h4 class="text-center">Plan Empresarial</h4>
                            <div class="text-center">
                                <span class="display-4 fw-bold">Personalizado</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="bi bi-check text-success me-2"></i>Todo del plan Premium</li>
                                <li class="mb-2"><i class="bi bi-check text-success me-2"></i>Autobuses dedicados</li>
                                <li class="mb-2"><i class="bi bi-check text-success me-2"></i>Branding corporativo</li>
                                <li class="mb-2"><i class="bi bi-check text-success me-2"></i>Soporte dedicado</li>
                                <li class="mb-2"><i class="bi bi-check text-success me-2"></i>Reportes mensuales</li>
                            </ul>
                        </div>
                        <div class="card-footer bg-white border-0 pb-4">
                            <a href="contacto.php" class="btn btn-outline-primary w-100">Contactar Ventas</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-5 bg-primary text-white">
        <div class="container text-center">
            <h2 class="display-5 mb-4">¿Listo para Comenzar?</h2>
            <p class="lead mb-4">Únete a más de 100 empresas que confían en 2Work</p>
            <a href="registro.php" class="btn btn-light btn-lg me-3">Registrarse</a>
            <a href="contacto.php" class="btn btn-outline-light btn-lg">Más Información</a>
        </div>
    </section>

    <?php include '../views/layout/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>