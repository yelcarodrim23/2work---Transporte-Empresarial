<?php
session_start();
require_once '../../config/database.php';
require_once './auth.php';

$mensaje = '';
$tipo_mensaje = '';
$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$usuario_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// CREAR
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['crear'])) {
    $identificacion = limpiar_dato($_POST['identificacion']);
    $contrasena = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);
    $nombre = limpiar_dato($_POST['nombre']);
    $primer_apellido = limpiar_dato($_POST['primer_apellido']);
    $segundo_apellido = limpiar_dato($_POST['segundo_apellido']);
    $email = limpiar_dato($_POST['email']);
    $telefono = limpiar_dato($_POST['telefono']);
    $tipo_usuario = $_POST['tipo_usuario'];
    
    $sql = "INSERT INTO usuarios (identificacion, contrasena, nombre, primer_apellido, segundo_apellido, email, telefono, tipo_usuario) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssss", $identificacion, $contrasena, $nombre, $primer_apellido, $segundo_apellido, $email, $telefono, $tipo_usuario);
    
    if ($stmt->execute()) {
        $mensaje = "Usuario creado exitosamente";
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
    $email = limpiar_dato($_POST['email']);
    $telefono = limpiar_dato($_POST['telefono']);
    $tipo_usuario = $_POST['tipo_usuario'];
    $estado = $_POST['estado'];
    
    // Si hay nueva contraseña
    if (!empty($_POST['nueva_contrasena'])) {
        $contrasena = password_hash($_POST['nueva_contrasena'], PASSWORD_DEFAULT);
        $sql = "UPDATE usuarios SET nombre=?, primer_apellido=?, segundo_apellido=?, email=?, telefono=?, tipo_usuario=?, estado=?, contrasena=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssssi", $nombre, $primer_apellido, $segundo_apellido, $email, $telefono, $tipo_usuario, $estado, $contrasena, $id);
    } else {
        $sql = "UPDATE usuarios SET nombre=?, primer_apellido=?, segundo_apellido=?, email=?, telefono=?, tipo_usuario=?, estado=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssi", $nombre, $primer_apellido, $segundo_apellido, $email, $telefono, $tipo_usuario, $estado, $id);
    }
    
    if ($stmt->execute()) {
        $mensaje = "Usuario actualizado exitosamente";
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
    // No permitir eliminar el propio usuario admin
    if ($id != $_SESSION['usuario_id']) {
        $sql = "DELETE FROM usuarios WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $mensaje = "Usuario eliminado";
            $tipo_mensaje = "success";
        }
    } else {
        $mensaje = "No puedes eliminarte a ti mismo";
        $tipo_mensaje = "danger";
    }
}

// Obtener usuarios
$sql_usuarios = "SELECT * FROM usuarios ORDER BY fecha_registro DESC";
$usuarios = $conn->query($sql_usuarios)->fetch_all(MYSQLI_ASSOC);

// Si está editando
$usuario_editar = null;
if ($action == 'edit' && $usuario_id > 0) {
    $sql_edit = "SELECT * FROM usuarios WHERE id = ?";
    $stmt_edit = $conn->prepare($sql_edit);
    $stmt_edit->bind_param("i", $usuario_id);
    $stmt_edit->execute();
    $usuario_editar = $stmt_edit->get_result()->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios - Admin</title>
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
                    <a class="nav-link active" href="./usuarios.php"><i class="bi bi-people"></i> Usuarios</a>
                    <a class="nav-link" href="./reservas.php"><i class="bi bi-calendar-check"></i> Reservas</a>
                    <hr class="bg-secondary">
                    <a class="nav-link text-danger" href="./logout.php"><i class="bi bi-box-arrow-left"></i> Cerrar
                        Sesión</a>
                </nav>
            </div>

            <!-- Contenido -->
            <div class="col-md-10 p-0">
                <nav class="navbar bg-white shadow-sm px-4">
                    <h4 class="mb-0"><i class="bi bi-people"></i> Gestión de Usuarios</h4>
                    <span class="badge bg-danger">Admin</span>
                </nav>

                <div class="p-4">
                    <?php if (!empty($mensaje)): ?>
                    <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible">
                        <?php echo $mensaje; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>

                    <?php if ($action == 'list'): ?>
                    <!-- Lista -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-white d-flex justify-content-between">
                            <h5 class="mb-0">Lista de Usuarios</h5>
                            <a href="?action=create" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> Nuevo Usuario
                            </a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Identificación</th>
                                            <th>Nombre</th>
                                            <th>Email</th>
                                            <th>Teléfono</th>
                                            <th>Tipo</th>
                                            <th>Estado</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($usuarios as $u): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($u['identificacion']); ?></strong>
                                            </td>
                                            <td><?php echo htmlspecialchars($u['nombre'] . ' ' . $u['primer_apellido']); ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($u['email']); ?></td>
                                            <td><?php echo htmlspecialchars($u['telefono']); ?></td>
                                            <td>
                                                <span
                                                    class="badge bg-<?php echo $u['tipo_usuario'] == 'administrador' ? 'danger' : 'primary'; ?>">
                                                    <?php echo ucfirst($u['tipo_usuario']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span
                                                    class="badge bg-<?php echo $u['estado'] == 'activo' ? 'success' : 'secondary'; ?>">
                                                    <?php echo ucfirst($u['estado']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="?action=edit&id=<?php echo $u['id']; ?>"
                                                    class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <?php if ($u['id'] != $_SESSION['usuario_id']): ?>
                                                <a href="?delete=<?php echo $u['id']; ?>"
                                                    class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('¿Eliminar?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <?php else: ?>
                    <!-- Formulario -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><?php echo $action == 'create' ? 'Nuevo Usuario' : 'Editar Usuario'; ?>
                            </h5>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <?php if ($action == 'edit'): ?>
                                <input type="hidden" name="id" value="<?php echo $usuario_editar['id']; ?>">
                                <?php endif; ?>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Identificación *</label>
                                        <input type="text" name="identificacion" class="form-control"
                                            value="<?php echo $usuario_editar['identificacion'] ?? ''; ?>"
                                            <?php echo $action == 'edit' ? 'readonly' : 'required'; ?>>
                                    </div>
                                    <?php if ($action == 'create'): ?>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Contraseña *</label>
                                        <input type="password" name="contrasena" class="form-control" required>
                                    </div>
                                    <?php else: ?>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Nueva Contraseña (dejar vacío para no cambiar)</label>
                                        <input type="password" name="nueva_contrasena" class="form-control">
                                    </div>
                                    <?php endif; ?>
                                </div>

                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Nombre *</label>
                                        <input type="text" name="nombre" class="form-control"
                                            value="<?php echo $usuario_editar['nombre'] ?? ''; ?>" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Primer Apellido *</label>
                                        <input type="text" name="primer_apellido" class="form-control"
                                            value="<?php echo $usuario_editar['primer_apellido'] ?? ''; ?>" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Segundo Apellido</label>
                                        <input type="text" name="segundo_apellido" class="form-control"
                                            value="<?php echo $usuario_editar['segundo_apellido'] ?? ''; ?>">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Email *</label>
                                        <input type="email" name="email" class="form-control"
                                            value="<?php echo $usuario_editar['email'] ?? ''; ?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Teléfono *</label>
                                        <input type="tel" name="telefono" class="form-control"
                                            value="<?php echo $usuario_editar['telefono'] ?? ''; ?>" required>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Tipo de Usuario *</label>
                                        <select name="tipo_usuario" class="form-select" required>
                                            <option value="cliente"
                                                <?php echo (isset($usuario_editar) && $usuario_editar['tipo_usuario'] == 'cliente') ? 'selected' : ''; ?>>
                                                Cliente</option>
                                            <option value="administrador"
                                                <?php echo (isset($usuario_editar) && $usuario_editar['tipo_usuario'] == 'administrador') ? 'selected' : ''; ?>>
                                                Administrador</option>
                                        </select>
                                    </div>
                                    <?php if ($action == 'edit'): ?>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Estado *</label>
                                        <select name="estado" class="form-select" required>
                                            <option value="activo"
                                                <?php echo $usuario_editar['estado'] == 'activo' ? 'selected' : ''; ?>>
                                                Activo</option>
                                            <option value="inactivo"
                                                <?php echo $usuario_editar['estado'] == 'inactivo' ? 'selected' : ''; ?>>
                                                Inactivo</option>
                                        </select>
                                    </div>
                                    <?php endif; ?>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit"
                                        name="<?php echo $action == 'create' ? 'crear' : 'actualizar'; ?>"
                                        class="btn btn-primary">
                                        <i class="bi bi-save"></i> Guardar
                                    </button>
                                    <a href="usuarios.php" class="btn btn-secondary">Cancelar</a>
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