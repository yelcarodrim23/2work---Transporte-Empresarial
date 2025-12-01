<?php
session_start();
require_once '../../config/database.php';
require_once './auth.php';

// Obtener estadísticas
$sql_usuarios = "SELECT COUNT(*) as total FROM usuarios WHERE tipo_usuario = 'cliente'";
$total_usuarios = $conn->query($sql_usuarios)->fetch_assoc()['total'];

$sql_buses = "SELECT COUNT(*) as total FROM buses";
$total_buses = $conn->query($sql_buses)->fetch_assoc()['total'];

$sql_reservas = "SELECT COUNT(*) as total FROM reservas WHERE estado = 'activa'";
$reservas_activas = $conn->query($sql_reservas)->fetch_assoc()['total'];

$sql_choferes = "SELECT COUNT(*) as total FROM choferes WHERE estado = 'activo'";
$total_choferes = $conn->query($sql_choferes)->fetch_assoc()['total'];

// Últimas reservas
$sql_ultimas = "SELECT r.*, u.nombre, u.primer_apellido, b.nombre as bus_nombre 
                FROM reservas r
                JOIN usuarios u ON r.usuario_id = u.id
                JOIN buses b ON r.bus_id = b.id
                ORDER BY r.fecha_creacion DESC LIMIT 5";
$ultimas_reservas = $conn->query($sql_ultimas)->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin 2Work</title>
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
        transition: all 0.3s;
    }

    .sidebar .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.1);
        color: white;
    }

    .sidebar .nav-link.active {
        background-color: #dc3545;
        color: white;
    }

    .stat-card {
        border-left: 4px solid;
        transition: transform 0.2s;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .navbar-admin {
        background: white;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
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
                    <small class="text-muted">2Work</small>
                </div>

                <nav class="nav flex-column p-3">
                    <a class="nav-link active" href="dashboard.php">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a class="nav-link" href="./buses.php">
                        <i class="bi bi-bus-front"></i> Gestionar Buses
                    </a>
                    <a class="nav-link" href="./choferes.php">
                        <i class="bi bi-person-badge"></i> Choferes
                    </a>
                    <a class="nav-link" href="./usuarios.php">
                        <i class="bi bi-people"></i> Usuarios
                    </a>
                    <a class="nav-link" href="./reservas.php">
                        <i class="bi bi-calendar-check"></i> Reservas
                    </a>
                    <a class="nav-link" href="reportes.php">
                        <i class="bi bi-file-earmark-bar-graph"></i> Reportes
                    </a>

                    <hr class="bg-secondary">

                    <a class="nav-link" href="../../index.php" target="_blank">
                        <i class="bi bi-box-arrow-up-right"></i> Ver Sitio Público
                    </a>
                    <a class="nav-link text-danger" href="./logout.php">
                        <i class="bi bi-box-arrow-left"></i> Cerrar Sesión
                    </a>
                </nav>
            </div>

            <!-- Contenido Principal -->
            <div class="col-md-10 p-0">
                <!-- Navbar -->
                <nav class="navbar navbar-admin px-4">
                    <div class="container-fluid">
                        <h4 class="mb-0">Dashboard</h4>
                        <div class="d-flex align-items-center">
                            <span class="me-3">
                                <i class="bi bi-person-circle"></i>
                                <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?>
                            </span>
                            <span class="badge bg-danger">Administrador</span>
                        </div>
                    </div>
                </nav>

                <!-- Contenido -->
                <div class="p-4">
                    <!-- Estadísticas -->
                    <div class="row mb-4">
                        <div class="col-md-3 mb-3">
                            <div class="card stat-card border-0 shadow-sm" style="border-left-color: #0d6efd;">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-muted mb-1">Usuarios</h6>
                                            <h2 class="mb-0"><?php echo $total_usuarios; ?></h2>
                                        </div>
                                        <i class="bi bi-people display-4 text-primary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 mb-3">
                            <div class="card stat-card border-0 shadow-sm" style="border-left-color: #198754;">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-muted mb-1">Buses</h6>
                                            <h2 class="mb-0"><?php echo $total_buses; ?></h2>
                                        </div>
                                        <i class="bi bi-bus-front display-4 text-success"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 mb-3">
                            <div class="card stat-card border-0 shadow-sm" style="border-left-color: #ffc107;">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-muted mb-1">Reservas Activas</h6>
                                            <h2 class="mb-0"><?php echo $reservas_activas; ?></h2>
                                        </div>
                                        <i class="bi bi-calendar-check display-4 text-warning"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 mb-3">
                            <div class="card stat-card border-0 shadow-sm" style="border-left-color: #dc3545;">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-muted mb-1">Choferes</h6>
                                            <h2 class="mb-0"><?php echo $total_choferes; ?></h2>
                                        </div>
                                        <i class="bi bi-person-badge display-4 text-danger"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Accesos Rápidos -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="mb-3">Accesos Rápidos</h5>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="buses.php?action=create" class="text-decoration-none">
                                <div class="card border-0 shadow-sm text-center h-100">
                                    <div class="card-body">
                                        <i class="bi bi-plus-circle display-4 text-success"></i>
                                        <h6 class="mt-2">Nuevo Bus</h6>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="usuarios.php" class="text-decoration-none">
                                <div class="card border-0 shadow-sm text-center h-100">
                                    <div class="card-body">
                                        <i class="bi bi-person-plus display-4 text-primary"></i>
                                        <h6 class="mt-2">Gestionar Usuarios</h6>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="reservas.php" class="text-decoration-none">
                                <div class="card border-0 shadow-sm text-center h-100">
                                    <div class="card-body">
                                        <i class="bi bi-calendar-check display-4 text-warning"></i>
                                        <h6 class="mt-2">Ver Reservas</h6>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="reportes.php" class="text-decoration-none">
                                <div class="card border-0 shadow-sm text-center h-100">
                                    <div class="card-body">
                                        <i class="bi bi-file-earmark-bar-graph display-4 text-info"></i>
                                        <h6 class="mt-2">Reportes</h6>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Últimas Reservas -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white">
                                    <h5 class="mb-0">
                                        <i class="bi bi-clock-history"></i> Últimas Reservas
                                    </h5>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Usuario</th>
                                                    <th>Bus</th>
                                                    <th>Fecha Inicio</th>
                                                    <th>Estado</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (empty($ultimas_reservas)): ?>
                                                <tr>
                                                    <td colspan="6" class="text-center py-4 text-muted">
                                                        No hay reservas registradas
                                                    </td>
                                                </tr>
                                                <?php else: ?>
                                                <?php foreach ($ultimas_reservas as $reserva): ?>
                                                <tr>
                                                    <td><?php echo $reserva['id']; ?></td>
                                                    <td><?php echo htmlspecialchars($reserva['nombre'] . ' ' . $reserva['primer_apellido']); ?>
                                                    </td>
                                                    <td><?php echo htmlspecialchars($reserva['bus_nombre']); ?></td>
                                                    <td><?php echo date('d/m/Y', strtotime($reserva['fecha_inicio'])); ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        $badge_class = '';
                                                        switch ($reserva['estado']) {
                                                            case 'activa': $badge_class = 'bg-success'; break;
                                                            case 'finalizada': $badge_class = 'bg-info'; break;
                                                            case 'cancelada': $badge_class = 'bg-danger'; break;
                                                        }
                                                        ?>
                                                        <span class="badge <?php echo $badge_class; ?>">
                                                            <?php echo ucfirst($reserva['estado']); ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <a href="reservas.php?id=<?php echo $reserva['id']; ?>"
                                                            class="btn btn-sm btn-outline-primary">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="card-footer bg-white text-end">
                                    <a href="reservas.php" class="btn btn-sm btn-primary">
                                        Ver todas las reservas <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>