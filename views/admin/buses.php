<?php
session_start();
require_once '../../config/database.php';
require_once './auth.php';

$mensaje = '';
$tipo_mensaje = '';
$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$bus_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Obtener choferes para el select
$sql_choferes = "SELECT * FROM choferes WHERE estado = 'activo' ORDER BY nombre";
$choferes = $conn->query($sql_choferes)->fetch_all(MYSQLI_ASSOC);

// CREAR
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['crear'])) {
    $codigo = limpiar_dato($_POST['codigo']);
    $nombre = limpiar_dato($_POST['nombre']);
    $capacidad = intval($_POST['capacidad']);
    $costo_km = floatval($_POST['costo_km']);
    $chofer_id = !empty($_POST['chofer_id']) ? intval($_POST['chofer_id']) : null;
    $descripcion = limpiar_dato($_POST['descripcion']);
    
    $sql = "INSERT INTO buses (codigo, nombre, capacidad, costo_km, chofer_id, descripcion, imagen) 
            VALUES (?, ?, ?, ?, ?, ?, 'assets/images/bus-default.png')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssiiss", $codigo, $nombre, $capacidad, $costo_km, $chofer_id, $descripcion);
    
    if ($stmt->execute()) {
        $mensaje = "Bus creado exitosamente";
        $tipo_mensaje = "success";
        $action = 'list';
    } else {
        $mensaje = "Error al crear el bus";
        $tipo_mensaje = "danger";
    }
}

// ACTUALIZAR
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['actualizar'])) {
    $id = intval($_POST['id']);
    $codigo = limpiar_dato($_POST['codigo']);
    $nombre = limpiar_dato($_POST['nombre']);
    $capacidad = intval($_POST['capacidad']);
    $costo_km = floatval($_POST['costo_km']);
    $chofer_id = !empty($_POST['chofer_id']) ? intval($_POST['chofer_id']) : null;
    $descripcion = limpiar_dato($_POST['descripcion']);
    $estado = $_POST['estado'];
    
    $sql = "UPDATE buses SET codigo=?, nombre=?, capacidad=?, costo_km=?, chofer_id=?, descripcion=?, estado=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssiisssi", $codigo, $nombre, $capacidad, $costo_km, $chofer_id, $descripcion, $estado, $id);
    
    if ($stmt->execute()) {
        $mensaje = "Bus actualizado exitosamente";
        $tipo_mensaje = "success";
        $action = 'list';
    } else {
        $mensaje = "Error al actualizar el bus";
        $tipo_mensaje = "danger";
    }
}

// ELIMINAR
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM buses WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $mensaje = "Bus eliminado exitosamente";
        $tipo_mensaje = "success";
    } else {
        $mensaje = "Error al eliminar el bus";
        $tipo_mensaje = "danger";
    }
}

// Obtener todos los buses
$sql_buses = "SELECT b.*, c.nombre as chofer_nombre, c.primer_apellido as chofer_apellido 
              FROM buses b 
              LEFT JOIN choferes c ON b.chofer_id = c.id 
              ORDER BY b.id DESC";
$buses = $conn->query($sql_buses)->fetch_all(MYSQLI_ASSOC);

// Si está editando, obtener el bus
$bus_editar = null;
if ($action == 'edit' && $bus_id > 0) {
    $sql_edit = "SELECT * FROM buses WHERE id = ?";
    $stmt_edit = $conn->prepare($sql_edit);
    $stmt_edit->bind_param("i", $bus_id);
    $stmt_edit->execute();
    $bus_editar = $stmt_edit->get_result()->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Buses - Admin</title>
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
                    <a class="nav-link active" href="./buses.php"><i class="bi bi-bus-front"></i> Gestionar Buses</a>
                    <a class="nav-link" href="./choferes.php"><i class="bi bi-person-badge"></i> Choferes</a>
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
                    <h4 class="mb-0"><i class="bi bi-bus-front"></i> Gestión de Buses</h4>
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
                    <!-- Lista de Buses -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Lista de Buses</h5>
                            <a href="?action=create" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> Nuevo Bus
                            </a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Código</th>
                                            <th>Nombre</th>
                                            <th>Capacidad</th>
                                            <th>Costo/km</th>
                                            <th>Chofer</th>
                                            <th>Estado</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($buses as $bus): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($bus['codigo']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($bus['nombre']); ?></td>
                                            <td><?php echo $bus['capacidad']; ?> personas</td>
                                            <td>₡<?php echo number_format($bus['costo_km'], 2); ?></td>
                                            <td>
                                                <?php 
                                                if ($bus['chofer_nombre']) {
                                                    echo htmlspecialchars($bus['chofer_nombre'] . ' ' . $bus['chofer_apellido']);
                                                } else {
                                                    echo '<span class="text-muted">Sin asignar</span>';
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                $badge = $bus['estado'] == 'disponible' ? 'success' : 
                                                        ($bus['estado'] == 'en_servicio' ? 'warning' : 'danger');
                                                ?>
                                                <span class="badge bg-<?php echo $badge; ?>">
                                                    <?php echo ucfirst(str_replace('_', ' ', $bus['estado'])); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="?action=edit&id=<?php echo $bus['id']; ?>"
                                                    class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="?delete=<?php echo $bus['id']; ?>"
                                                    class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('¿Eliminar este bus?')">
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

                    <?php elseif ($action == 'create' || $action == 'edit'): ?>
                    <!-- Formulario Crear/Editar -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <?php echo $action == 'create' ? 'Nuevo Bus' : 'Editar Bus'; ?>
                            </h5>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <?php if ($action == 'edit'): ?>
                                <input type="hidden" name="id" value="<?php echo $bus_editar['id']; ?>">
                                <?php endif; ?>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Código *</label>
                                        <input type="text" name="codigo" class="form-control"
                                            value="<?php echo $bus_editar['codigo'] ?? ''; ?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Nombre del Bus *</label>
                                        <input type="text" name="nombre" class="form-control"
                                            value="<?php echo $bus_editar['nombre'] ?? ''; ?>" required>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Capacidad (personas) *</label>
                                        <input type="number" name="capacidad" class="form-control"
                                            value="<?php echo $bus_editar['capacidad'] ?? ''; ?>" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Costo por km *</label>
                                        <input type="number" step="0.01" name="costo_km" class="form-control"
                                            value="<?php echo $bus_editar['costo_km'] ?? ''; ?>" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Chofer Asignado</label>
                                        <select name="chofer_id" class="form-select">
                                            <option value="">Sin asignar</option>
                                            <?php foreach ($choferes as $chofer): ?>
                                            <option value="<?php echo $chofer['id']; ?>"
                                                <?php echo (isset($bus_editar['chofer_id']) && $bus_editar['chofer_id'] == $chofer['id']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($chofer['nombre'] . ' ' . $chofer['primer_apellido']); ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <?php if ($action == 'edit'): ?>
                                <div class="mb-3">
                                    <label class="form-label">Estado</label>
                                    <select name="estado" class="form-select">
                                        <option value="disponible"
                                            <?php echo $bus_editar['estado'] == 'disponible' ? 'selected' : ''; ?>>
                                            Disponible</option>
                                        <option value="en_servicio"
                                            <?php echo $bus_editar['estado'] == 'en_servicio' ? 'selected' : ''; ?>>En
                                            Servicio</option>
                                        <option value="mantenimiento"
                                            <?php echo $bus_editar['estado'] == 'mantenimiento' ? 'selected' : ''; ?>>
                                            Mantenimiento</option>
                                    </select>
                                </div>
                                <?php endif; ?>

                                <div class="mb-3">
                                    <label class="form-label">Descripción</label>
                                    <textarea name="descripcion" class="form-control"
                                        rows="3"><?php echo $bus_editar['descripcion'] ?? ''; ?></textarea>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit"
                                        name="<?php echo $action == 'create' ? 'crear' : 'actualizar'; ?>"
                                        class="btn btn-primary">
                                        <i class="bi bi-save"></i> Guardar
                                    </button>
                                    <a href="buses.php" class="btn btn-secondary">Cancelar</a>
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
</body>

</html>