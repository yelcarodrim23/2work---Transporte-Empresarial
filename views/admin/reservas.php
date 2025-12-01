<?php
session_start();
require_once '../../config/database.php';
require_once './auth.php';

$mensaje = '';
$tipo_mensaje = '';

// ACTUALIZAR ESTADO DE RESERVA
if (isset($_GET['finalizar'])) {
    $id = intval($_GET['finalizar']);
    $sql = "UPDATE reservas SET estado = 'finalizada', fecha_fin = NOW() WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $mensaje = "Reserva marcada como finalizada";
        $tipo_mensaje = "success";
    }
}

if (isset($_GET['activar'])) {
    $id = intval($_GET['activar']);
    $sql = "UPDATE reservas SET estado = 'activa' WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $mensaje = "Reserva activada";
        $tipo_mensaje = "success";
    }
}

// Obtener todas las reservas con JOIN
$sql_reservas = "SELECT r.*, 
                 u.nombre as usuario_nombre, u.primer_apellido as usuario_apellido, u.email as usuario_email,
                 b.codigo as bus_codigo, b.nombre as bus_nombre,
                 e.nombre as empresa_nombre,
                 ru.nombre as ruta_nombre, ru.origen, ru.destino
                 FROM reservas r
                 JOIN usuarios u ON r.usuario_id = u.id
                 JOIN buses b ON r.bus_id = b.id
                 LEFT JOIN empresas e ON r.empresa_id = e.id
                 LEFT JOIN rutas ru ON r.ruta_id = ru.id
                 ORDER BY r.fecha_creacion DESC";
$reservas = $conn->query($sql_reservas)->fetch_all(MYSQLI_ASSOC);

// Estadísticas
$total_reservas = count($reservas);
$activas = array_filter($reservas, fn($r) => $r['estado'] == 'activa');
$finalizadas = array_filter($reservas, fn($r) => $r['estado'] == 'finalizada');
$canceladas = array_filter($reservas, fn($r) => $r['estado'] == 'cancelada');
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Reservas - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
    body {
        background-color: #f8f9fa;
    }

    .sidebar {
        min-height: 100vh;
        background: linear-gradient(180deg, #212529 0%, #343a40 100%);
        color: white;
    }

    .sidebar .nav-link {
        color: rgba(255, 255, 255, 0.7);
        padding: 0.75rem 1rem;
        border-radius: 5px;
        margin-bottom: 0.25rem;
    }

    .sidebar .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.1);
        color: white;
    }

    .sidebar .nav-link.active {
        background-color: #dc3545;
        color: white;
    }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar p-0">
                <div class="p-3 text-center border-bottom border-secondary">
                    <i class="bi bi-shield-lock-fill display-4"></i>
                    <h5 class="mt-2 mb-0">Admin Panel</h5>
                </div>
                <nav class="nav flex-column p-3">
                    <a class="nav-link" href="./dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
                    <a class="nav-link" href="./buses.php"><i class="bi bi-bus-front"></i> Buses</a>
                    <a class="nav-link" href="./choferes.php"><i class="bi bi-person-badge"></i> Choferes</a>
                    <a class="nav-link" href="./usuarios.php"><i class="bi bi-people"></i> Usuarios</a>
                    <a class="nav-link active" href="./reservas.php"><i class="bi bi-calendar-check"></i> Reservas</a>
                    <hr class="bg-secondary">
                    <a class="nav-link text-danger" href="./logout.php"><i class="bi bi-box-arrow-left"></i> Cerrar
                        Sesión</a>
                </nav>
            </div>

            <!-- Contenido -->
            <div class="col-md-10 p-0">
                <nav class="navbar bg-white shadow-sm px-4">
                    <h4 class="mb-0"><i class="bi bi-calendar-check"></i> Gestión de Reservas</h4>
                    <span class="badge bg-danger">Admin</span>
                </nav>

                <div class="p-4">
                    <?php if (!empty($mensaje)): ?>
                    <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible">
                        <?php echo $mensaje; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>

                    <!-- Estadísticas -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body text-center">
                                    <i class="bi bi-calendar-check display-4 text-primary"></i>
                                    <h3 class="mt-2"><?php echo $total_reservas; ?></h3>
                                    <p class="mb-0 text-muted">Total</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body text-center">
                                    <i class="bi bi-check-circle display-4 text-success"></i>
                                    <h3 class="mt-2"><?php echo count($activas); ?></h3>
                                    <p class="mb-0 text-muted">En Curso</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body text-center">
                                    <i class="bi bi-check-all display-4 text-info"></i>
                                    <h3 class="mt-2"><?php echo count($finalizadas); ?></h3>
                                    <p class="mb-0 text-muted">Finalizadas</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body text-center">
                                    <i class="bi bi-x-circle display-4 text-danger"></i>
                                    <h3 class="mt-2"><?php echo count($canceladas); ?></h3>
                                    <p class="mb-0 text-muted">Canceladas</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filtros -->
                    <div class="card shadow-sm mb-3">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <select class="form-select" id="filtroEstado">
                                        <option value="">Todos los estados</option>
                                        <option value="activa">En Curso</option>
                                        <option value="finalizada">Finalizadas</option>
                                        <option value="cancelada">Canceladas</option>
                                    </select>
                                </div>
                                <div class="col-md-9">
                                    <input type="text" class="form-control" id="buscar"
                                        placeholder="Buscar por usuario, bus, empresa...">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Lista de Reservas -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-white">
                            <h5 class="mb-0">Todas las Reservas</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>ID</th>
                                            <th>Usuario</th>
                                            <th>Bus</th>
                                            <th>Ruta</th>
                                            <th>Fecha Inicio</th>
                                            <th>Fecha Fin</th>
                                            <th>Estado</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tablaReservas">
                                        <?php foreach ($reservas as $r): ?>
                                        <tr data-estado="<?php echo $r['estado']; ?>"
                                            data-busqueda="<?php echo strtolower($r['usuario_nombre'] . ' ' . $r['bus_nombre'] . ' ' . ($r['empresa_nombre'] ?? '')); ?>">
                                            <td><strong>#<?php echo $r['id']; ?></strong></td>
                                            <td>
                                                <?php echo htmlspecialchars($r['usuario_nombre'] . ' ' . $r['usuario_apellido']); ?>
                                                <br><small
                                                    class="text-muted"><?php echo htmlspecialchars($r['usuario_email']); ?></small>
                                            </td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($r['bus_nombre']); ?></strong>
                                                <br><small
                                                    class="text-muted"><?php echo htmlspecialchars($r['bus_codigo']); ?></small>
                                            </td>
                                            <td>
                                                <?php if ($r['ruta_nombre']): ?>
                                                <small><?php echo htmlspecialchars($r['origen'] . ' → ' . $r['destino']); ?></small>
                                                <?php else: ?>
                                                <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo date('d/m/Y', strtotime($r['fecha_inicio'])); ?></td>
                                            <td>
                                                <?php 
                                                if ($r['fecha_fin']) {
                                                    echo date('d/m/Y', strtotime($r['fecha_fin']));
                                                } else {
                                                    echo '<span class="text-muted">En curso</span>';
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                $badge = '';
                                                $texto = '';
                                                switch ($r['estado']) {
                                                    case 'activa':
                                                        $badge = 'success';
                                                        $texto = 'En Curso';
                                                        break;
                                                    case 'finalizada':
                                                        $badge = 'info';
                                                        $texto = 'Finalizado';
                                                        break;
                                                    case 'cancelada':
                                                        $badge = 'danger';
                                                        $texto = 'Cancelada';
                                                        break;
                                                }
                                                ?>
                                                <span
                                                    class="badge bg-<?php echo $badge; ?>"><?php echo $texto; ?></span>
                                            </td>
                                            <td>
                                                <?php if ($r['estado'] == 'activa'): ?>
                                                <a href="?finalizar=<?php echo $r['id']; ?>"
                                                    class="btn btn-sm btn-success"
                                                    onclick="return confirm('¿Marcar como finalizada?')"
                                                    title="Marcar como finalizada">
                                                    <i class="bi bi-check-circle"></i>
                                                </a>
                                                <?php elseif ($r['estado'] == 'finalizada'): ?>
                                                <a href="?activar=<?php echo $r['id']; ?>"
                                                    class="btn btn-sm btn-warning"
                                                    onclick="return confirm('¿Reactivar reserva?')" title="Reactivar">
                                                    <i class="bi bi-arrow-counterclockwise"></i>
                                                </a>
                                                <?php endif; ?>

                                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                                    data-bs-target="#modal<?php echo $r['id']; ?>">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                            </td>
                                        </tr>

                                        <!-- Modal Detalle -->
                                        <div class="modal fade" id="modal<?php echo $r['id']; ?>">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-primary text-white">
                                                        <h5 class="modal-title">Detalles de Reserva
                                                            #<?php echo $r['id']; ?></h5>
                                                        <button type="button" class="btn-close btn-close-white"
                                                            data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-md-6 mb-3">
                                                                <strong>Usuario:</strong><br>
                                                                <?php echo htmlspecialchars($r['usuario_nombre'] . ' ' . $r['usuario_apellido']); ?><br>
                                                                <small><?php echo htmlspecialchars($r['usuario_email']); ?></small>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <strong>Bus:</strong><br>
                                                                <?php echo htmlspecialchars($r['bus_nombre']); ?><br>
                                                                <small><?php echo htmlspecialchars($r['bus_codigo']); ?></small>
                                                            </div>
                                                        </div>
                                                        <?php if ($r['empresa_nombre']): ?>
                                                        <div class="mb-3">
                                                            <strong>Empresa:</strong>
                                                            <?php echo htmlspecialchars($r['empresa_nombre']); ?>
                                                        </div>
                                                        <?php endif; ?>
                                                        <?php if ($r['ruta_nombre']): ?>
                                                        <div class="mb-3">
                                                            <strong>Ruta:</strong>
                                                            <?php echo htmlspecialchars($r['ruta_nombre']); ?><br>
                                                            <small><?php echo htmlspecialchars($r['origen'] . ' → ' . $r['destino']); ?></small>
                                                        </div>
                                                        <?php endif; ?>
                                                        <div class="row">
                                                            <div class="col-md-6 mb-3">
                                                                <strong>Fecha Inicio:</strong><br>
                                                                <?php echo date('d/m/Y', strtotime($r['fecha_inicio'])); ?>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <strong>Fecha Fin:</strong><br>
                                                                <?php echo $r['fecha_fin'] ? date('d/m/Y', strtotime($r['fecha_fin'])) : 'En curso'; ?>
                                                            </div>
                                                        </div>
                                                        <?php if ($r['costo_total']): ?>
                                                        <div class="mb-3">
                                                            <strong>Costo Total:</strong>
                                                            ₡<?php echo number_format($r['costo_total'], 2); ?>
                                                        </div>
                                                        <?php endif; ?>
                                                        <?php if ($r['observaciones']): ?>
                                                        <div class="mb-3">
                                                            <strong>Observaciones:</strong><br>
                                                            <?php echo htmlspecialchars($r['observaciones']); ?>
                                                        </div>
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
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Filtros
    document.getElementById('filtroEstado').addEventListener('change', filtrar);
    document.getElementById('buscar').addEventListener('input', filtrar);

    function filtrar() {
        const estado = document.getElementById('filtroEstado').value;
        const busqueda = document.getElementById('buscar').value.toLowerCase();
        const filas = document.querySelectorAll('#tablaReservas tr');

        filas.forEach(fila => {
            const filaEstado = fila.dataset.estado;
            const filaBusqueda = fila.dataset.busqueda;
            let mostrar = true;

            if (estado && filaEstado !== estado) mostrar = false;
            if (busqueda && !filaBusqueda.includes(busqueda)) mostrar = false;

            fila.style.display = mostrar ? '' : 'none';
        });
    }
    </script>
</body>

</html>