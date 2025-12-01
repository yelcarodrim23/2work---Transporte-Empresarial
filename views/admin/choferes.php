<?php
session_start();
require_once '../../config/database.php';
require_once './auth.php';

$mensaje = '';
$tipo_mensaje = '';
$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$chofer_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// CREAR
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['crear'])) {
    $identificacion = limpiar_dato($_POST['identificacion']);
    $nombre = limpiar_dato($_POST['nombre']);
    $primer_apellido = limpiar_dato($_POST['primer_apellido']);
    $segundo_apellido = limpiar_dato($_POST['segundo_apellido']);
    $telefono = limpiar_dato($_POST['telefono']);
    $licencia = limpiar_dato($_POST['licencia']);
    $fecha_vencimiento = $_POST['fecha_vencimiento'];
    
    $sql = "INSERT INTO choferes (identificacion, nombre, primer_apellido, segundo_apellido, telefono, licencia, fecha_vencimiento_licencia) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $identificacion, $nombre, $primer_apellido, $segundo_apellido, $telefono, $licencia, $fecha_vencimiento);
    
    if ($stmt->execute()) {
        $mensaje = "Chofer registrado exitosamente";
        $tipo_mensaje = "success";
        $action = 'list';
    } else {
        $mensaje = "Error: " . $conn->error;
        $tipo_mensaje = "danger";
    }
}

// ACTUALIZAR
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['actualizar'])) {
    $id = intval($_POST['id']);
    $nombre = limpiar_dato($_POST['nombre']);
    $primer_apellido = limpiar_dato($_POST['primer_apellido']);
    $segundo_apellido = limpiar_dato($_POST['segundo_apellido']);
    $telefono = limpiar_dato($_POST['telefono']);
    $licencia = limpiar_dato($_POST['licencia']);
    $fecha_vencimiento = $_POST['fecha_vencimiento'];
    $estado = $_POST['estado'];
    
    $sql = "UPDATE choferes SET nombre=?, primer_apellido=?, segundo_apellido=?, telefono=?, licencia=?, fecha_vencimiento_licencia=?, estado=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssi", $nombre, $primer_apellido, $segundo_apellido, $telefono, $licencia, $fecha_vencimiento, $estado, $id);
    
    if ($stmt->execute()) {
        $mensaje = "Chofer actualizado exitosamente";
        $tipo_mensaje = "success";
        $action = 'list';
    } else {
        $mensaje = "Error al actualizar";
        $tipo_mensaje = "danger";
    }
}

// ELIMINAR
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Verificar si tiene buses asignados
    $sql_check = "SELECT COUNT(*) as total FROM buses WHERE chofer_id = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("i", $id);
    $stmt_check->execute();
    $buses_asignados = $stmt_check->get_result()->fetch_assoc()['total'];
    
    if ($buses_asignados > 0) {
        $mensaje = "No se puede eliminar. El chofer tiene $buses_asignados bus(es) asignado(s)";
        $tipo_mensaje = "danger";
    } else {
        $sql = "DELETE FROM choferes WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $mensaje = "Chofer eliminado exitosamente";
            $tipo_mensaje = "success";
        }
    }
}

// Obtener todos los choferes con cantidad de buses asignados
$sql_choferes = "SELECT c.*, 
                 COUNT(b.id) as buses_asignados
                 FROM choferes c
                 LEFT JOIN buses b ON c.id = b.chofer_id
                 GROUP BY c.id
                 ORDER BY c.fecha_registro DESC";
$choferes = $conn->query($sql_choferes)->fetch_all(MYSQLI_ASSOC);

// Si está editando
$chofer_editar = null;
if ($action == 'edit' && $chofer_id > 0) {
    $sql_edit = "SELECT * FROM choferes WHERE id = ?";
    $stmt_edit = $conn->prepare($sql_edit);
    $stmt_edit->bind_param("i", $chofer_id);
    $stmt_edit->execute();
    $chofer_editar = $stmt_edit->get_result()->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Choferes - Admin</title>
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

    .licencia-vencida {
        background-color: #f8d7da;
    }

    .licencia-proxima {
        background-color: #fff3cd;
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
                    <a class="nav-link active" href="./choferes.php"><i class="bi bi-person-badge"></i> Choferes</a>
                    <a class="nav-link" href="./usuarios.php"><i class="bi bi-people"></i> Usuarios</a>
                    <a class="nav-link" href="./reservas.php"><i class="bi bi-calendar-check"></i> Reservas</a>
                    <hr class="bg-secondary">
                    <a class="nav-link text-danger" href="./logout.php"><i class="bi bi-box-arrow-left"></i> Cerrar
                        Sesión</a>
                </nav>
            </div>

            <!-- Contenido -->
            <div class="col-md-10 p-0">
                <nav class="navbar bg-white shadow-sm px-4">
                    <h4 class="mb-0"><i class="bi bi-person-badge"></i> Gestión de Choferes</h4>
                    <span class="badge bg-danger">Admin</span>
                </nav>

                <div class="p-4">
                    <?php if (!empty($mensaje)): ?>
                    <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible fade show">
                        <?php echo $mensaje; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>

                    <?php if ($action == 'list'): ?>
                    <!-- Lista de Choferes -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body text-center">
                                    <i class="bi bi-person-badge display-4 text-primary"></i>
                                    <h3 class="mt-2"><?php echo count($choferes); ?></h3>
                                    <p class="mb-0 text-muted">Total Choferes</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body text-center">
                                    <i class="bi bi-check-circle display-4 text-success"></i>
                                    <h3 class="mt-2">
                                        <?php echo count(array_filter($choferes, fn($c) => $c['estado'] == 'activo')); ?>
                                    </h3>
                                    <p class="mb-0 text-muted">Activos</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body text-center">
                                    <i class="bi bi-bus-front display-4 text-warning"></i>
                                    <h3 class="mt-2">
                                        <?php echo array_sum(array_column($choferes, 'buses_asignados')); ?>
                                    </h3>
                                    <p class="mb-0 text-muted">Buses Asignados</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body text-center">
                                    <i class="bi bi-exclamation-triangle display-4 text-danger"></i>
                                    <h3 class="mt-2">
                                        <?php 
                                        $vencidas = 0;
                                        foreach ($choferes as $c) {
                                            if (strtotime($c['fecha_vencimiento_licencia']) < time()) {
                                                $vencidas++;
                                            }
                                        }
                                        echo $vencidas;
                                        ?>
                                    </h3>
                                    <p class="mb-0 text-muted">Licencias Vencidas</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Lista de Choferes</h5>
                            <a href="?action=create" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> Nuevo Chofer
                            </a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Identificación</th>
                                            <th>Nombre Completo</th>
                                            <th>Teléfono</th>
                                            <th>Licencia</th>
                                            <th>Vencimiento</th>
                                            <th>Buses</th>
                                            <th>Estado</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($choferes as $c): ?>
                                        <?php
                                        // Verificar vencimiento de licencia
                                        $fecha_venc = strtotime($c['fecha_vencimiento_licencia']);
                                        $hoy = time();
                                        $dias_diferencia = ($fecha_venc - $hoy) / (60 * 60 * 24);
                                        
                                        $clase_fila = '';
                                        if ($dias_diferencia < 0) {
                                            $clase_fila = 'licencia-vencida'; // Vencida
                                        } elseif ($dias_diferencia < 30) {
                                            $clase_fila = 'licencia-proxima'; // Por vencer
                                        }
                                        ?>
                                        <tr class="<?php echo $clase_fila; ?>">
                                            <td><strong><?php echo htmlspecialchars($c['identificacion']); ?></strong>
                                            </td>
                                            <td>
                                                <?php echo htmlspecialchars($c['nombre'] . ' ' . $c['primer_apellido'] . ' ' . $c['segundo_apellido']); ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($c['telefono']); ?></td>
                                            <td><code><?php echo htmlspecialchars($c['licencia']); ?></code></td>
                                            <td>
                                                <?php echo date('d/m/Y', strtotime($c['fecha_vencimiento_licencia'])); ?>
                                                <?php if ($dias_diferencia < 0): ?>
                                                <br><small class="text-danger"><strong>¡VENCIDA!</strong></small>
                                                <?php elseif ($dias_diferencia < 30): ?>
                                                <br><small class="text-warning"><strong>Vence pronto</strong></small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($c['buses_asignados'] > 0): ?>
                                                <span class="badge bg-info"><?php echo $c['buses_asignados']; ?>
                                                    bus(es)</span>
                                                <?php else: ?>
                                                <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span
                                                    class="badge bg-<?php echo $c['estado'] == 'activo' ? 'success' : 'secondary'; ?>">
                                                    <?php echo ucfirst($c['estado']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="?action=edit&id=<?php echo $c['id']; ?>"
                                                    class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="?delete=<?php echo $c['id']; ?>"
                                                    class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('¿Eliminar este chofer?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Leyenda -->
                    <div class="card mt-3 border-0">
                        <div class="card-body">
                            <small>
                                <span class="badge" style="background-color: #f8d7da;">Rojo</span> Licencia vencida
                                &nbsp;
                                <span class="badge" style="background-color: #fff3cd;">Amarillo</span> Vence en menos de
                                30 días
                            </small>
                        </div>
                    </div>

                    <?php elseif ($action == 'create' || $action == 'edit'): ?>
                    <!-- Formulario Crear/Editar -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <?php echo $action == 'create' ? 'Nuevo Chofer' : 'Editar Chofer'; ?>
                            </h5>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <?php if ($action == 'edit'): ?>
                                <input type="hidden" name="id" value="<?php echo $chofer_editar['id']; ?>">
                                <?php endif; ?>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Identificación (Cédula) *</label>
                                        <input type="text" name="identificacion" class="form-control"
                                            value="<?php echo $chofer_editar['identificacion'] ?? ''; ?>"
                                            <?php echo $action == 'edit' ? 'readonly' : 'required'; ?>>
                                        <small class="text-muted">Formato: 1-2345-6789</small>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Teléfono *</label>
                                        <input type="tel" name="telefono" class="form-control"
                                            value="<?php echo $chofer_editar['telefono'] ?? ''; ?>"
                                            placeholder="8888-7777" required>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Nombre *</label>
                                        <input type="text" name="nombre" class="form-control"
                                            value="<?php echo $chofer_editar['nombre'] ?? ''; ?>" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Primer Apellido *</label>
                                        <input type="text" name="primer_apellido" class="form-control"
                                            value="<?php echo $chofer_editar['primer_apellido'] ?? ''; ?>" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Segundo Apellido</label>
                                        <input type="text" name="segundo_apellido" class="form-control"
                                            value="<?php echo $chofer_editar['segundo_apellido'] ?? ''; ?>">
                                    </div>
                                </div>

                                <hr>
                                <h6 class="mb-3"><i class="bi bi-card-text"></i> Datos de Licencia</h6>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Número de Licencia *</label>
                                        <input type="text" name="licencia" class="form-control"
                                            value="<?php echo $chofer_editar['licencia'] ?? ''; ?>"
                                            placeholder="D2-12345" required>
                                        <small class="text-muted">Debe ser licencia tipo D2 para transporte
                                            público</small>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Fecha de Vencimiento *</label>
                                        <input type="date" name="fecha_vencimiento" class="form-control"
                                            value="<?php echo $chofer_editar['fecha_vencimiento_licencia'] ?? ''; ?>"
                                            min="<?php echo date('Y-m-d'); ?>" required>
                                        <small class="text-muted">La licencia debe estar vigente</small>
                                    </div>
                                </div>

                                <?php if ($action == 'edit'): ?>
                                <div class="mb-3">
                                    <label class="form-label">Estado *</label>
                                    <select name="estado" class="form-select" required>
                                        <option value="activo"
                                            <?php echo $chofer_editar['estado'] == 'activo' ? 'selected' : ''; ?>>
                                            Activo
                                        </option>
                                        <option value="inactivo"
                                            <?php echo $chofer_editar['estado'] == 'inactivo' ? 'selected' : ''; ?>>
                                            Inactivo
                                        </option>
                                    </select>
                                </div>

                                <div class="alert alert-info">
                                    <i class="bi bi-info-circle"></i>
                                    <strong>Nota:</strong> Si desactivas este chofer, seguirá asignado a los buses
                                    actuales,
                                    pero no podrás asignarlo a nuevos buses.
                                </div>
                                <?php endif; ?>

                                <div class="d-flex gap-2">
                                    <button type="submit"
                                        name="<?php echo $action == 'create' ? 'crear' : 'actualizar'; ?>"
                                        class="btn btn-primary">
                                        <i class="bi bi-save"></i> Guardar
                                    </button>
                                    <a href="choferes.php" class="btn btn-secondary">
                                        <i class="bi bi-x-circle"></i> Cancelar
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Validar formato de licencia
    document.addEventListener('DOMContentLoaded', function() {
        const licenciaInput = document.querySelector('input[name="licencia"]');
        if (licenciaInput) {
            licenciaInput.addEventListener('blur', function() {
                const valor = this.value.toUpperCase();
                if (valor && !valor.startsWith('D2-')) {
                    alert('La licencia debe ser tipo D2 (Ej: D2-12345)');
                }
                this.value = valor;
            });
        }

        // Validar que la fecha de vencimiento no sea pasada
        const fechaInput = document.querySelector('input[name="fecha_vencimiento"]');
        if (fechaInput) {
            fechaInput.addEventListener('change', function() {
                const fechaSeleccionada = new Date(this.value);
                const hoy = new Date();
                hoy.setHours(0, 0, 0, 0);

                if (fechaSeleccionada < hoy) {
                    alert('La fecha de vencimiento no puede ser anterior a hoy');
                    this.value = '';
                }
            });
        }
    });
    </script>
</body>

</html>