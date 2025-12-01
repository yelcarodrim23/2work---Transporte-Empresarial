<?php
session_start();

// Usar la conexión a la base de datos (misma estrategia que en views/reservar.php)
require_once __DIR__ . '/../config/database.php';

$buses = [];
// Obtener buses disponibles desde la BD
$sql = "SELECT * FROM buses WHERE estado = 'disponible' ORDER BY nombre";
$resultado = $conn->query($sql);
if ($resultado && $resultado->num_rows > 0) {
    $buses = $resultado->fetch_all(MYSQLI_ASSOC);
}
// Cargar características relacionadas desde la tabla `caracteristicas_buses`
if (!empty($buses)) {
    $ids = array_column($buses, 'id');
    $ids = array_map('intval', $ids);
    $in = implode(',', $ids);
    if (!empty($in)) {
        $sql_car = "SELECT bus_id, caracteristica FROM caracteristicas_buses WHERE bus_id IN ($in)";
        $res_car = $conn->query($sql_car);
        $map = [];
        if ($res_car) {
            while ($row = $res_car->fetch_assoc()) {
                $map[intval($row['bus_id'])][] = $row['caracteristica'];
            }
        }

        foreach ($buses as &$bus) {
            $bid = intval($bus['id']);
            $bus['caracteristicas'] = isset($map[$bid]) ? $map[$bid] : [];
        }
        unset($bus);
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flotilla - 2Work</title>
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
                    <h1 class="display-4 fw-bold mb-3">Nuestra Flotilla</h1>
                    <p class="lead">Autobuses modernos y confortables para cada necesidad</p>
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="bg-white text-dark p-3 rounded">
                        <h5 class="mb-0">Total de Buses</h5>
                        <p class="display-4 mb-0 text-primary fw-bold"><?php echo count($buses); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Filtros -->
    <section class="py-4 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-3 mb-3">
                    <label class="form-label"><i class="bi bi-funnel"></i> Filtrar por capacidad</label>
                    <select class="form-select" id="filtroCapacidad">
                        <option value="">Todas las capacidades</option>
                        <option value="25">Hasta 25 personas</option>
                        <option value="40">Hasta 40 personas</option>
                        <option value="50">Hasta 50 personas</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label"><i class="bi bi-cash"></i> Filtrar por precio</label>
                    <select class="form-select" id="filtroPrecio">
                        <option value="">Todos los precios</option>
                        <option value="700">Hasta ₡700/km</option>
                        <option value="1000">Hasta ₡1000/km</option>
                        <option value="1500">Hasta ₡1500/km</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label"><i class="bi bi-sort-alpha-down"></i> Ordenar por</label>
                    <select class="form-select" id="ordenar">
                        <option value="nombre">Nombre</option>
                        <option value="capacidad">Capacidad</option>
                        <option value="precio">Precio</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label"><i class="bi bi-search"></i> Buscar</label>
                    <input type="text" class="form-control" id="buscar" placeholder="Buscar autobús...">
                </div>
            </div>
        </div>
    </section>

    <!-- Flotilla de Autobuses -->
    <section class="py-5">
        <div class="container">
            <div class="row" id="busesContainer">
                <?php foreach($buses as $bus): ?>
                <div class="col-lg-4 col-md-6 mb-4 bus-item" data-capacidad="<?php echo $bus['capacidad']; ?>"
                    data-precio="<?php echo $bus['costo_km']; ?>"
                    data-nombre="<?php echo strtolower($bus['nombre']); ?>">
                    <div class="card bus-card h-100 border-0 shadow-sm">
                        <img src="../public/<?php echo htmlspecialchars($bus['imagen']); ?>" class="card-img-top"
                            alt="<?php echo htmlspecialchars($bus['nombre']); ?>">
                        <div class="position-absolute top-0 end-0 m-3">
                            <span class="badge bg-primary"><?php echo $bus['codigo']; ?></span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold"><?php echo $bus['nombre']; ?></h5>
                            <p class="card-text text-muted"><?php echo $bus['descripcion']; ?></p>

                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span><i class="bi bi-people-fill text-primary"></i> Capacidad:</span>
                                    <strong><?php echo $bus['capacidad']; ?> pasajeros</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span><i class="bi bi-currency-dollar text-success"></i> Costo por km:</span>
                                    <strong>₡<?php echo number_format($bus['costo_km'], 0); ?></strong>
                                </div>
                            </div>

                            <div class="mb-3">
                                <small class="text-muted d-block mb-2"><strong>Características:</strong></small>
                                <div class="d-flex flex-wrap gap-1">
                                    <?php if (!empty($bus['caracteristicas']) && is_array($bus['caracteristicas'])): foreach($bus['caracteristicas'] as $caracteristica): ?>
                                    <span class="badge bg-light text-dark border">
                                        <i class="bi bi-check-circle-fill text-success"></i>
                                        <?php echo htmlspecialchars($caracteristica); ?>
                                    </span>
                                    <?php endforeach; endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-white border-0">
                            <?php if(isset($_SESSION['usuario_id'])): ?>
                            <a href="reservar.php?bus_id=<?php echo $bus['id']; ?>" class="btn btn-primary w-100">
                                <i class="bi bi-calendar-check"></i> Reservar Ahora
                            </a>
                            <?php else: ?>
                            <a href="login.php" class="btn btn-outline-primary w-100">
                                <i class="bi bi-box-arrow-in-right"></i> Inicia sesión para reservar
                            </a>
                            <?php endif; ?>
                            <button class="btn btn-outline-secondary w-100 mt-2" data-bs-toggle="modal"
                                data-bs-target="#modalDetalle<?php echo $bus['id']; ?>">
                                <i class="bi bi-info-circle"></i> Ver Detalles
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Modal de Detalle -->
                <div class="modal fade" id="modalDetalle<?php echo $bus['id']; ?>" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title"><?php echo $bus['nombre']; ?> - <?php echo $bus['codigo']; ?>
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <img src="../public/<?php echo htmlspecialchars($bus['imagen']); ?>"
                                    class="img-fluid rounded mb-3 mx-auto d-block"
                                    alt="<?php echo htmlspecialchars($bus['nombre']); ?>">
                                <h6>Descripción:</h6>
                                <p><?php echo $bus['descripcion']; ?></p>
                                <h6>Especificaciones:</h6>
                                <ul>
                                    <li><strong>Capacidad:</strong> <?php echo $bus['capacidad']; ?> pasajeros</li>
                                    <li><strong>Costo por kilómetro:</strong>
                                        ₡<?php echo number_format($bus['costo_km'], 0); ?></li>
                                    <li><strong>Código:</strong> <?php echo $bus['codigo']; ?></li>
                                </ul>
                                <h6>Características incluidas:</h6>
                                <ul>
                                    <?php if (!empty($bus['caracteristicas']) && is_array($bus['caracteristicas'])): foreach($bus['caracteristicas'] as $caracteristica): ?>
                                    <li><?php echo htmlspecialchars($caracteristica); ?></li>
                                    <?php endforeach; endif; ?>
                                </ul>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                <?php if(isset($_SESSION['usuario_id'])): ?>
                                <a href="reservar.php?bus_id=<?php echo $bus['id']; ?>" class="btn btn-primary">
                                    <i class="bi bi-calendar-check"></i> Reservar
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div id="noResults" class="text-center py-5" style="display: none;">
                <i class="bi bi-search display-1 text-muted"></i>
                <h3 class="mt-3">No se encontraron resultados</h3>
                <p class="text-muted">Intenta ajustar los filtros de búsqueda</p>
            </div>
        </div>
    </section>

    <!-- Información Adicional -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">¿Por qué elegir nuestra flotilla?</h2>
            <div class="row">
                <div class="col-md-3 text-center mb-4">
                    <i class="bi bi-shield-check display-4 text-primary mb-3"></i>
                    <h5>Mantenimiento Preventivo</h5>
                    <p class="text-muted">Todos nuestros autobuses reciben mantenimiento cada 5,000 km</p>
                </div>
                <div class="col-md-3 text-center mb-4">
                    <i class="bi bi-award display-4 text-primary mb-3"></i>
                    <h5>Conductores Certificados</h5>
                    <p class="text-muted">Personal capacitado con licencia profesional D2</p>
                </div>
                <div class="col-md-3 text-center mb-4">
                    <i class="bi bi-geo-alt display-4 text-primary mb-3"></i>
                    <h5>GPS en Tiempo Real</h5>
                    <p class="text-muted">Monitoreo 24/7 de todas nuestras unidades</p>
                </div>
                <div class="col-md-3 text-center mb-4">
                    <i class="bi bi-headset display-4 text-primary mb-3"></i>
                    <h5>Soporte 24/7</h5>
                    <p class="text-muted">Atención al cliente disponible todo el día</p>
                </div>
            </div>
        </div>
    </section>

    <?php include 'layout/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Funcionalidad de filtros
    document.addEventListener('DOMContentLoaded', function() {
        const filtroCapacidad = document.getElementById('filtroCapacidad');
        const filtroPrecio = document.getElementById('filtroPrecio');
        const buscar = document.getElementById('buscar');
        const ordenar = document.getElementById('ordenar');
        const busesContainer = document.getElementById('busesContainer');
        const noResults = document.getElementById('noResults');

        function filtrarBuses() {
            const capacidadMax = filtroCapacidad.value;
            const precioMax = filtroPrecio.value;
            const searchText = buscar.value.toLowerCase();
            const buses = document.querySelectorAll('.bus-item');
            let visibleCount = 0;

            buses.forEach(bus => {
                const capacidad = parseInt(bus.dataset.capacidad);
                const precio = parseInt(bus.dataset.precio);
                const nombre = bus.dataset.nombre;

                let mostrar = true;

                if (capacidadMax && capacidad > parseInt(capacidadMax)) {
                    mostrar = false;
                }

                if (precioMax && precio > parseInt(precioMax)) {
                    mostrar = false;
                }

                if (searchText && !nombre.includes(searchText)) {
                    mostrar = false;
                }

                bus.style.display = mostrar ? 'block' : 'none';
                if (mostrar) visibleCount++;
            });

            noResults.style.display = visibleCount === 0 ? 'block' : 'none';
        }

        filtroCapacidad.addEventListener('change', filtrarBuses);
        filtroPrecio.addEventListener('change', filtrarBuses);
        buscar.addEventListener('input', filtrarBuses);
    });
    </script>
</body>

</html>