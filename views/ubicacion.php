<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubicación - 2Work</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../public/assets/css/style.css">
    <style>
    #map {
        height: 500px;
        width: 100%;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .info-card {
        border-left: 4px solid #0d6efd;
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
                    <h1 class="display-4 fw-bold mb-3">Nuestra Ubicación</h1>
                    <p class="lead">Visítanos en nuestras oficinas centrales</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Mapa e Información -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <!-- Mapa -->
                <div class="col-lg-8 mb-4">
                    <div class="card border-0 shadow">
                        <div class="card-body p-0">
                            <div id="map"></div>
                        </div>
                    </div>

                    <!-- Cómo llegar -->
                    <div class="card border-0 shadow mt-4">
                        <div class="card-body">
                            <h5 class="card-title mb-3">
                                <i class="bi bi-signpost-2 text-primary"></i> ¿Cómo llegar?
                            </h5>
                            <div class="accordion" id="accordionLlegar">
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseAuto">
                                            <i class="bi bi-car-front me-2"></i> En Automóvil
                                        </button>
                                    </h2>
                                    <div id="collapseAuto" class="accordion-collapse collapse show"
                                        data-bs-parent="#accordionLlegar">
                                        <div class="accordion-body">
                                            <p><strong>Desde San José Centro:</strong></p>
                                            <ol>
                                                <li>Tome la Autopista General Cañas hacia el oeste</li>
                                                <li>Salga en la salida de La Uruca</li>
                                                <li>Gire a la derecha en Avenida 10</li>
                                                <li>Nuestras oficinas están 200 metros al norte del Tribunal Supremo de
                                                    Elecciones</li>
                                            </ol>
                                            <p class="mb-0"><strong>Tiempo estimado:</strong> 15-20 minutos desde el
                                                centro</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseBus">
                                            <i class="bi bi-bus-front me-2"></i> En Transporte Público
                                        </button>
                                    </h2>
                                    <div id="collapseBus" class="accordion-collapse collapse"
                                        data-bs-parent="#accordionLlegar">
                                        <div class="accordion-body">
                                            <p><strong>Rutas de autobús disponibles:</strong></p>
                                            <ul>
                                                <li><strong>Línea Sabana-Cementerio:</strong> Baje en la parada del TSE
                                                    y camine 200m al norte</li>
                                                <li><strong>Línea Tibás-Uruca:</strong> Baje en La Uruca y camine 300m
                                                    hacia el este</li>
                                                <li><strong>Línea San José-Alajuela:</strong> Baje en La Uruca</li>
                                            </ul>
                                            <p class="mb-0"><strong>Tiempo estimado:</strong> 25-30 minutos</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseUber">
                                            <i class="bi bi-taxi-front me-2"></i> En Taxi/Uber
                                        </button>
                                    </h2>
                                    <div id="collapseUber" class="accordion-collapse collapse"
                                        data-bs-parent="#accordionLlegar">
                                        <div class="accordion-body">
                                            <p>Puedes solicitar un taxi o Uber directamente a nuestra dirección:</p>
                                            <p class="fw-bold">2Work - Oficinas Centrales, La Uruca, San José</p>
                                            <p><strong>Costo aproximado desde el centro:</strong> ₡3,000 - ₡4,500</p>
                                            <p class="mb-0"><strong>Tiempo estimado:</strong> 15 minutos</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Información de Contacto -->
                <div class="col-lg-4">
                    <!-- Dirección -->
                    <div class="card border-0 shadow info-card mb-4">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="bi bi-geo-alt-fill text-primary"></i> Dirección
                            </h5>
                            <p class="card-text">
                                <strong>Oficinas Centrales 2Work</strong><br>
                                La Uruca, San José<br>
                                200 metros norte del TSE<br>
                                Edificio Plaza Roble, 3er piso<br>
                                Costa Rica
                            </p>
                            <a href="https://www.google.com/maps/dir//9.9574557,-84.1210484" target="_blank"
                                class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-map"></i> Abrir en Google Maps
                            </a>
                        </div>
                    </div>

                    <!-- Horarios -->
                    <div class="card border-0 shadow info-card mb-4">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="bi bi-clock-fill text-primary"></i> Horario de Atención
                            </h5>
                            <table class="table table-sm mb-0">
                                <tbody>
                                    <tr>
                                        <td><strong>Lunes - Viernes</strong></td>
                                        <td class="text-end">6:00 AM - 8:00 PM</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Sábados</strong></td>
                                        <td class="text-end">8:00 AM - 2:00 PM</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Domingos</strong></td>
                                        <td class="text-end">Cerrado</td>
                                    </tr>
                                </tbody>
                            </table>
                            <hr>
                            <small class="text-muted">
                                <i class="bi bi-info-circle"></i> Atención telefónica 24/7
                            </small>
                        </div>
                    </div>

                    <!-- Contacto -->
                    <div class="card border-0 shadow info-card mb-4">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="bi bi-telephone-fill text-primary"></i> Contacto
                            </h5>
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2">
                                    <i class="bi bi-telephone"></i>
                                    <a href="tel:+50670755451" class="text-decoration-none">+506 7075-5451</a>
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-whatsapp text-success"></i>
                                    <a href="https://wa.me/50670755451" target="_blank"
                                        class="text-decoration-none">+506 7075-5451</a>
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-envelope"></i>
                                    <a href="mailto:empresa.2work@gmail.com"
                                        class="text-decoration-none">empresa.2work@gmail.com</a>
                                </li>
                                <li class="mb-0">
                                    <i class="bi bi-headset"></i>
                                    <a href="mailto:empresa.2work@gmail.com"
                                        class="text-decoration-none">empresa.2work@gmail.com</a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Parking -->
                    <div class="card border-0 shadow info-card">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="bi bi-p-circle-fill text-primary"></i> Estacionamiento
                            </h5>
                            <p class="mb-2">
                                <i class="bi bi-check-circle text-success"></i> Parqueo gratuito para visitantes
                            </p>
                            <p class="mb-2">
                                <i class="bi bi-check-circle text-success"></i> 50 espacios disponibles
                            </p>
                            <p class="mb-0">
                                <i class="bi bi-check-circle text-success"></i> Acceso para personas con discapacidad
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Otras Sucursales -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Otras Ubicaciones</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="bi bi-geo-alt text-primary"></i> Heredia
                            </h5>
                            <p class="text-muted mb-2">Centro comercial Plaza Mayor</p>
                            <p class="mb-1"><i class="bi bi-telephone"></i> +506 2260-5500</p>
                            <p class="mb-0"><small class="text-muted">Lun-Vie: 8am-6pm</small></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="bi bi-geo-alt text-primary"></i> Cartago
                            </h5>
                            <p class="text-muted mb-2">Frente al Tecnológico de Costa Rica</p>
                            <p class="mb-1"><i class="bi bi-telephone"></i> +506 2551-8800</p>
                            <p class="mb-0"><small class="text-muted">Lun-Vie: 8am-6pm</small></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="bi bi-geo-alt text-primary"></i> Alajuela
                            </h5>
                            <p class="text-muted mb-2">Centro de Alajuela, 200m del Parque Central</p>
                            <p class="mb-1"><i class="bi bi-telephone"></i> +506 2440-2200</p>
                            <p class="mb-0"><small class="text-muted">Lun-Vie: 8am-6pm</small></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'layout/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Google Maps API -->
    <script>
    // Inicializar el mapa
    function initMap() {
        // Coordenadas de La Uruca, San José (cerca del TSE)
        const oficina2Work = {
            lat: 9.9574557,
            lng: -84.1210484
        };

        // Crear el mapa
        const map = new google.maps.Map(document.getElementById("map"), {
            zoom: 16,
            center: oficina2Work,
            mapTypeControl: true,
            streetViewControl: true,
            fullscreenControl: true,
        });

        // Marcador personalizado
        const marker = new google.maps.Marker({
            position: oficina2Work,
            map: map,
            title: "2Work - Oficinas Centrales",
            animation: google.maps.Animation.DROP,
        });

        // Ventana de información
        const infowindow = new google.maps.InfoWindow({
            content: `
                    <div style="padding: 10px;">
                        <h6 style="margin: 0 0 10px 0; color: #0d6efd;">
                            <i class="bi bi-bus-front-fill"></i> 2Work
                        </h6>
                        <p style="margin: 0 0 5px 0;"><strong>Oficinas Centrales</strong></p>
                        <p style="margin: 0 0 5px 0;">La Uruca, San José</p>
                        <p style="margin: 0 0 10px 0;">200m norte del TSE</p>
                        <a href="https://www.google.com/maps/dir//${oficina2Work.lat},${oficina2Work.lng}" 
                           target="_blank" 
                           style="color: #0d6efd; text-decoration: none;">
                            <i class="bi bi-map"></i> Cómo llegar
                        </a>
                    </div>
                `,
        });

        // Abrir info al hacer click en el marcador
        marker.addListener("click", () => {
            infowindow.open(map, marker);
        });

        // Abrir info automáticamente
        infowindow.open(map, marker);
    }

    // Manejar errores de carga de la API
    window.gm_authFailure = function() {
        document.getElementById('map').innerHTML =
            '<div class="alert alert-warning m-3">' +
            '<i class="bi bi-exclamation-triangle"></i> ' +
            'No se pudo cargar el mapa. Por favor, verifica tu API Key de Google Maps.' +
            '</div>';
    };
    </script>

    <!-- Reemplaza TU_API_KEY con tu clave de Google Maps -->
    <script
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAQHvEk6YnEXf3rZK81sfmr4tDY-IUb948&callback=initMap&libraries=places&v=weekly"
        async defer></script>
</body>

</html>