<?php
session_start();

// Verificar que el usuario esté logueado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once '../config/database.php';

$usuario_id = $_SESSION['usuario_id'];
$mensaje = '';
$tipo_mensaje = '';

// Mostrar mensaje de sesión si existe
if (isset($_SESSION['mensaje'])) {
    $mensaje = $_SESSION['mensaje'];
    $tipo_mensaje = $_SESSION['tipo_mensaje'];
    unset($_SESSION['mensaje']);
    unset($_SESSION['tipo_mensaje']);
}

// Obtener todas las reservas del usuario con información relacionada
$sql = "SELECT r.*, 
        b.codigo as bus_codigo, b.nombre as bus_nombre, b.capacidad,
        e.nombre as empresa_nombre,
        ru.nombre as ruta_nombre, ru.origen, ru.destino
        FROM reservas r
        LEFT JOIN buses b ON r.bus_id = b.id
        LEFT JOIN empresas e ON r.empresa_id = e.id
        LEFT JOIN rutas ru ON r.ruta_id = ru.id
        WHERE r.usuario_id = ?
        ORDER BY r.fecha_creacion DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$resultado = $stmt->get_result();
$reservas = $resultado->fetch_all(MYSQLI_ASSOC);

// Calcular estadísticas
$total_reservas = count($reservas);
$reservas_activas = 0;
$reservas_finalizadas = 0;
$reservas_canceladas = 0;

foreach ($reservas as $reserva) {
    switch ($reserva['estado']) {
        case 'activa':
            $reservas_activas++;
            break;
        case 'finalizada':
            $reservas_finalizadas++;
            break;
        case 'cancelada':
            $reservas_canceladas++;
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Reservas - 2Work</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../public/assets/css/style.css">
    <style>
    .estado-badge {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 600;
    }

    .reserva-card {
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .reserva-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15) !important;
    }

    .timeline-item {
        position: relative;
        padding-left: 40px;
        padding-bottom: 30px;
    }

    .timeline-item::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #dee2e6;
    }

    .timeline-item:last-child::before {
        display: none;
    }

    .timeline-dot {
        position: absolute;
        left: 8px;
        top: 5px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        border: 3px solid #fff;
        box-shadow: 0 0 0 2px #0d6efd;
    }
    </style>
</head>

<body>
    <?php include 'layout/header.php'; ?>

    <!-- Hero Section -->
    <section class="bg-primary text-white py-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="mb-0">
                        <i class="bi bi-calendar-check"></i> Mis Reservas
                    </h1>
                    <p class="mb-0 mt-2">Gestiona tus servicios de transporte</p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <a href="./flotilla.php" class="btn btn-light">
                        <i class="bi bi-plus-circle"></i> Nueva Reserva
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Estadísticas -->
    <section class="py-4 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-calendar-check display-4 text-primary mb-2"></i>
                            <h3 class="mb-0"><?php echo $total_reservas; ?></h3>
                            <p class="text-muted mb-0">Total</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-check-circle display-4 text-success mb-2"></i>
                            <h3 class="mb-0"><?php echo $reservas_activas; ?></h3>
                            <p class="text-muted mb-0">Activas</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-check-all display-4 text-info mb-2"></i>
                            <h3 class="mb-0"><?php echo $reservas_finalizadas; ?></h3>
                            <p class="text-muted mb-0">Finalizadas</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-x-circle display-4 text-danger mb-2"></i>
                            <h3 class="mb-0"><?php echo $reservas_canceladas; ?></h3>
                            <p class="text-muted mb-0">Canceladas</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Filtros -->
    <section class="py-3 bg-white border-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-3 mb-2">
                    <select class="form-select" id="filtroEstado">
                        <option value="">Todos los estados</option>
                        <option value="activa">Activas</option>
                        <option value="finalizada">Finalizadas</option>
                        <option value="cancelada">Canceladas</option>
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <select class="form-select" id="filtroTipo">
                        <option value="">Todos los tipos</option>
                        <option value="mensual">Mensuales</option>
                        <option value="especial">Especiales</option>
                        <option value="diario">Diarios</option>
                    </select>
                </div>
                <div class="col-md-6 mb-2">
                    <input type="text" class="form-control" id="buscar" placeholder="Buscar por bus, ruta o empresa...">
                </div>
            </div>
        </div>
    </section>

    <!-- Lista de Reservas -->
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

            <?php if (empty($reservas)): ?>
            <!-- Sin reservas -->
            <div class="text-center py-5">
                <i class="bi bi-calendar-x display-1 text-muted"></i>
                <h3 class="mt-4">No tienes reservas aún</h3>
                <p class="text-muted mb-4">Comienza a reservar tus viajes con nosotros</p>
                <a href="./flotilla.php" class="btn btn-primary btn-lg">
                    <i class="bi bi-plus-circle"></i> Hacer mi primera reserva
                </a>
            </div>
            <?php else: ?>
            <!-- Tabs de navegación -->
            <ul class="nav nav-tabs mb-4" id="reservasTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="lista-tab" data-bs-toggle="tab" data-bs-target="#lista"
                        type="button">
                        <i class="bi bi-grid-3x3-gap"></i> Vista de Tarjetas
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="timeline-tab" data-bs-toggle="tab" data-bs-target="#timeline"
                        type="button">
                        <i class="bi bi-clock-history"></i> Línea de Tiempo
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="reservasTabContent">
                <!-- Vista de Tarjetas -->
                <div class="tab-pane fade show active" id="lista" role="tabpanel">
                    <div class="row" id="reservasContainer">
                        <?php foreach ($reservas as $reserva): ?>
                        <div class="col-lg-6 mb-4 reserva-item" data-estado="<?php echo $reserva['estado']; ?>"
                            data-tipo="<?php echo $reserva['tipo_servicio']; ?>"
                            data-busqueda="<?php echo strtolower($reserva['bus_nombre'] . ' ' . ($reserva['ruta_nombre'] ?? '') . ' ' . ($reserva['empresa_nombre'] ?? '')); ?>">
                            <div class="card reserva-card border-0 shadow-sm h-100">
                                <div
                                    class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-0">
                                            <i class="bi bi-bus-front text-primary"></i>
                                            <?php echo htmlspecialchars($reserva['bus_nombre']); ?>
                                        </h6>
                                        <small
                                            class="text-muted"><?php echo htmlspecialchars($reserva['bus_codigo']); ?></small>
                                    </div>
                                    <?php
                                    $badge_class = '';
                                    $icon = '';
                                    switch ($reserva['estado']) {
                                        case 'activa':
                                            $badge_class = 'bg-success';
                                            $icon = 'bi-check-circle';
                                            break;
                                        case 'finalizada':
                                            $badge_class = 'bg-info';
                                            $icon = 'bi-check-all';
                                            break;
                                        case 'cancelada':
                                            $badge_class = 'bg-danger';
                                            $icon = 'bi-x-circle';
                                            break;
                                    }
                                    ?>
                                    <span class="badge <?php echo $badge_class; ?> estado-badge">
                                        <i class="bi <?php echo $icon; ?>"></i>
                                        <?php echo ucfirst($reserva['estado']); ?>
                                    </span>
                                </div>
                                <div class="card-body">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <small class="text-muted d-block">Tipo de servicio</small>
                                            <strong><?php echo ucfirst($reserva['tipo_servicio']); ?></strong>
                                        </div>
                                        <div class="col-6">
                                            <small class="text-muted d-block">Capacidad</small>
                                            <strong><?php echo $reserva['capacidad']; ?> pasajeros</strong>
                                        </div>
                                    </div>

                                    <?php if ($reserva['ruta_nombre']): ?>
                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-1">
                                            <i class="bi bi-signpost-2"></i> Ruta
                                        </small>
                                        <div class="d-flex align-items-center">
                                            <span
                                                class="badge bg-light text-dark"><?php echo htmlspecialchars($reserva['origen']); ?></span>
                                            <i class="bi bi-arrow-right mx-2"></i>
                                            <span
                                                class="badge bg-light text-dark"><?php echo htmlspecialchars($reserva['destino']); ?></span>
                                        </div>
                                    </div>
                                    <?php endif; ?>

                                    <?php if ($reserva['empresa_nombre']): ?>
                                    <div class="mb-3">
                                        <small class="text-muted d-block">
                                            <i class="bi bi-building"></i> Empresa
                                        </small>
                                        <strong><?php echo htmlspecialchars($reserva['empresa_nombre']); ?></strong>
                                    </div>
                                    <?php endif; ?>

                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <small class="text-muted d-block">Fecha inicio</small>
                                            <strong><?php echo date('d/m/Y', strtotime($reserva['fecha_inicio'])); ?></strong>
                                        </div>
                                        <div class="col-6">
                                            <small class="text-muted d-block">Fecha fin</small>
                                            <strong>
                                                <?php 
                                                if ($reserva['fecha_fin']) {
                                                    echo date('d/m/Y', strtotime($reserva['fecha_fin']));
                                                } else {
                                                    echo '<span class="text-muted">En curso</span>';
                                                }
                                                ?>
                                            </strong>
                                        </div>
                                    </div>

                                    <?php if ($reserva['costo_total']): ?>
                                    <div class="mb-3">
                                        <small class="text-muted d-block">Costo total</small>
                                        <h5 class="mb-0 text-success">
                                            ₡<?php echo number_format($reserva['costo_total'], 2); ?></h5>
                                    </div>
                                    <?php endif; ?>

                                    <?php if ($reserva['observaciones']): ?>
                                    <div class="mb-3">
                                        <small class="text-muted d-block">Observaciones</small>
                                        <p class="mb-0 small"><?php echo htmlspecialchars($reserva['observaciones']); ?>
                                        </p>
                                    </div>
                                    <?php endif; ?>

                                    <small class="text-muted">
                                        <i class="bi bi-calendar"></i> Creada el
                                        <?php echo date('d/m/Y H:i', strtotime($reserva['fecha_creacion'])); ?>
                                    </small>
                                </div>
                                <div class="card-footer bg-white border-0">
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-sm btn-outline-primary flex-fill" data-bs-toggle="modal"
                                            data-bs-target="#modalDetalle<?php echo $reserva['id']; ?>">
                                            <i class="bi bi-eye"></i> Ver detalles
                                        </button>
                                        <?php if ($reserva['estado'] == 'activa'): ?>
                                        <button class="btn btn-sm btn-outline-danger"
                                            onclick="confirmarCancelacion(<?php echo $reserva['id']; ?>)">
                                            <i class="bi bi-x-circle"></i> Cancelar
                                        </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal de detalle -->
                        <div class="modal fade" id="modalDetalle<?php echo $reserva['id']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title">
                                            <i class="bi bi-info-circle"></i> Detalles de Reserva
                                            #<?php echo $reserva['id']; ?>
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white"
                                            data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <h6 class="text-muted">Bus</h6>
                                                <p class="mb-0"><?php echo htmlspecialchars($reserva['bus_nombre']); ?>
                                                </p>
                                                <small
                                                    class="text-muted"><?php echo htmlspecialchars($reserva['bus_codigo']); ?></small>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <h6 class="text-muted">Estado</h6>
                                                <span class="badge <?php echo $badge_class; ?> estado-badge">
                                                    <?php echo ucfirst($reserva['estado']); ?>
                                                </span>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <h6 class="text-muted">Tipo de servicio</h6>
                                                <p class="mb-0"><?php echo ucfirst($reserva['tipo_servicio']); ?></p>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <h6 class="text-muted">Capacidad</h6>
                                                <p class="mb-0"><?php echo $reserva['capacidad']; ?> pasajeros</p>
                                            </div>
                                        </div>
                                        <?php if ($reserva['ruta_nombre']): ?>
                                        <hr>
                                        <h6 class="text-muted">Ruta</h6>
                                        <p class="mb-1">
                                            <strong><?php echo htmlspecialchars($reserva['ruta_nombre']); ?></strong>
                                        </p>
                                        <p class="mb-0">De: <?php echo htmlspecialchars($reserva['origen']); ?></p>
                                        <p class="mb-0">A: <?php echo htmlspecialchars($reserva['destino']); ?></p>
                                        <?php endif; ?>
                                        <?php if ($reserva['empresa_nombre']): ?>
                                        <hr>
                                        <h6 class="text-muted">Empresa</h6>
                                        <p class="mb-0"><?php echo htmlspecialchars($reserva['empresa_nombre']); ?></p>
                                        <?php endif; ?>
                                        <hr>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <h6 class="text-muted">Fecha inicio</h6>
                                                <p class="mb-0">
                                                    <?php echo date('d/m/Y', strtotime($reserva['fecha_inicio'])); ?>
                                                </p>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <h6 class="text-muted">Fecha fin</h6>
                                                <p class="mb-0">
                                                    <?php 
                                                    echo $reserva['fecha_fin'] 
                                                        ? date('d/m/Y', strtotime($reserva['fecha_fin'])) 
                                                        : 'En curso';
                                                    ?>
                                                </p>
                                            </div>
                                        </div>
                                        <?php if ($reserva['costo_total']): ?>
                                        <hr>
                                        <h6 class="text-muted">Costo total</h6>
                                        <h4 class="text-success mb-0">
                                            ₡<?php echo number_format($reserva['costo_total'], 2); ?></h4>
                                        <?php endif; ?>
                                        <?php if ($reserva['observaciones']): ?>
                                        <hr>
                                        <h6 class="text-muted">Observaciones</h6>
                                        <p class="mb-0"><?php echo htmlspecialchars($reserva['observaciones']); ?></p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Cerrar</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div id="noResults" class="text-center py-5" style="display: none;">
                        <i class="bi bi-search display-1 text-muted"></i>
                        <h3 class="mt-3">No se encontraron reservas</h3>
                        <p class="text-muted">Intenta ajustar los filtros de búsqueda</p>
                    </div>
                </div>

                <!-- Vista de Timeline -->
                <div class="tab-pane fade" id="timeline" role="tabpanel">
                    <div class="row">
                        <div class="col-lg-8 mx-auto">
                            <?php foreach ($reservas as $reserva): ?>
                            <div class="timeline-item">
                                <div
                                    class="timeline-dot bg-<?php echo $reserva['estado'] == 'activa' ? 'success' : ($reserva['estado'] == 'finalizada' ? 'info' : 'danger'); ?>">
                                </div>
                                <div class="card border-0 shadow-sm">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                <h5 class="mb-1"><?php echo htmlspecialchars($reserva['bus_nombre']); ?>
                                                </h5>
                                                <small class="text-muted">
                                                    <?php echo date('d/m/Y', strtotime($reserva['fecha_inicio'])); ?>
                                                    <?php if ($reserva['fecha_fin']): ?>
                                                    - <?php echo date('d/m/Y', strtotime($reserva['fecha_fin'])); ?>
                                                    <?php endif; ?>
                                                </small>
                                            </div>
                                            <span class="badge <?php echo $badge_class; ?>">
                                                <?php echo ucfirst($reserva['estado']); ?>
                                            </span>
                                        </div>
                                        <?php if ($reserva['ruta_nombre']): ?>
                                        <p class="mb-2">
                                            <i class="bi bi-signpost-2 text-primary"></i>
                                            <?php echo htmlspecialchars($reserva['origen'] . ' → ' . $reserva['destino']); ?>
                                        </p>
                                        <?php endif; ?>
                                        <?php if ($reserva['empresa_nombre']): ?>
                                        <p class="mb-0">
                                            <i class="bi bi-building text-primary"></i>
                                            <?php echo htmlspecialchars($reserva['empresa_nombre']); ?>
                                        </p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <?php include 'layout/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Sistema de filtros
    document.addEventListener('DOMContentLoaded', function() {
        const filtroEstado = document.getElementById('filtroEstado');
        const filtroTipo = document.getElementById('filtroTipo');
        const buscar = document.getElementById('buscar');
        const reservasContainer = document.getElementById('reservasContainer');
        const noResults = document.getElementById('noResults');

        function filtrarReservas() {
            const estado = filtroEstado?.value || '';
            const tipo = filtroTipo?.value || '';
            const searchText = buscar?.value.toLowerCase() || '';
            const reservas = document.querySelectorAll('.reserva-item');
            let visibleCount = 0;

            reservas.forEach(reserva => {
                const reservaEstado = reserva.dataset.estado;
                const reservaTipo = reserva.dataset.tipo;
                const reservaBusqueda = reserva.dataset.busqueda;

                let mostrar = true;

                if (estado && reservaEstado !== estado) {
                    mostrar = false;
                }

                if (tipo && reservaTipo !== tipo) {
                    mostrar = false;
                }

                if (searchText && !reservaBusqueda.includes(searchText)) {
                    mostrar = false;
                }

                reserva.style.display = mostrar ? 'block' : 'none';
                if (mostrar) visibleCount++;
            });

            if (noResults && reservasContainer) {
                noResults.style.display = visibleCount === 0 ? 'block' : 'none';
            }
        }

        if (filtroEstado) filtroEstado.addEventListener('change', filtrarReservas);
        if (filtroTipo) filtroTipo.addEventListener('change', filtrarReservas);
        if (buscar) buscar.addEventListener('input', filtrarReservas);
    });

    // Confirmar cancelación
    function confirmarCancelacion(reservaId) {
        if (confirm('¿Estás seguro de que deseas cancelar esta reserva?')) {
            window.location.href = '../config/cancelar_reserva.php?id=' + reservaId;
        }
    }
    </script>
</body>

</html>