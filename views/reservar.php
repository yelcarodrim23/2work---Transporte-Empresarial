<?php
session_start();

// Verificar que el usuario esté logueado
if (!isset($_SESSION['usuario_id'])) {
    $_SESSION['mensaje_login'] = "Debes iniciar sesión para hacer una reserva";
    header("Location: ../login.php");
    exit();
}

require_once '../config/database.php';

$usuario_id = $_SESSION['usuario_id'];
$bus_id = isset($_GET['bus_id']) ? intval($_GET['bus_id']) : 0;
$mensaje = '';
$tipo_mensaje = '';

// Obtener información del bus
if ($bus_id > 0) {
    $sql_bus = "SELECT * FROM buses WHERE id = ? AND estado = 'disponible'";
    $stmt_bus = $conn->prepare($sql_bus);
    $stmt_bus->bind_param("i", $bus_id);
    $stmt_bus->execute();
    $resultado_bus = $stmt_bus->get_result();
    
    if ($resultado_bus->num_rows == 0) {
        $_SESSION['mensaje'] = "Bus no disponible";
        $_SESSION['tipo_mensaje'] = "danger";
        header("Location: ./flotilla.php");
        exit();
    }
    
    $bus = $resultado_bus->fetch_assoc();
} else {
    header("Location: ./flotilla.php");
    exit();
}

// Obtener empresas
$sql_empresas = "SELECT * FROM empresas WHERE estado = 'activo' ORDER BY nombre";
$empresas = $conn->query($sql_empresas)->fetch_all(MYSQLI_ASSOC);

// Obtener rutas
$sql_rutas = "SELECT * FROM rutas WHERE estado = 'activa' ORDER BY nombre";
$rutas = $conn->query($sql_rutas)->fetch_all(MYSQLI_ASSOC);

// Procesar formulario de reserva
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $empresa_id = !empty($_POST['empresa_id']) ? intval($_POST['empresa_id']) : null;
    $ruta_id = !empty($_POST['ruta_id']) ? intval($_POST['ruta_id']) : null;
    $fecha_inicio = $_POST['fecha_inicio'];
    $tipo_servicio = $_POST['tipo_servicio'];
    $observaciones = limpiar_dato($_POST['observaciones']);
    
    // Calcular costo estimado
    $costo_total = null;
    if ($ruta_id && $tipo_servicio == 'mensual') {
        $sql_ruta = "SELECT distancia_km FROM rutas WHERE id = ?";
        $stmt_ruta = $conn->prepare($sql_ruta);
        $stmt_ruta->bind_param("i", $ruta_id);
        $stmt_ruta->execute();
        $distancia = $stmt_ruta->get_result()->fetch_assoc()['distancia_km'];
        
        if ($distancia) {
            // Costo mensual = distancia * costo_km * 2 viajes diarios * 22 días laborales
            $costo_total = $distancia * $bus['costo_km'] * 2 * 22;
        }
    }
    
    // Validaciones
    $errores = [];
    
    if (empty($fecha_inicio)) {
        $errores[] = "La fecha de inicio es obligatoria";
    } elseif (strtotime($fecha_inicio) < strtotime(date('Y-m-d'))) {
        $errores[] = "La fecha de inicio no puede ser anterior a hoy";
    }
    
    if (empty($errores)) {
        // Calcular fecha fin (1 mes después)
        $fecha_fin = date('Y-m-d', strtotime($fecha_inicio . ' +1 month'));
        
        $sql_insert = "INSERT INTO reservas (usuario_id, bus_id, empresa_id, ruta_id, fecha_inicio, fecha_fin, tipo_servicio, costo_total, observaciones) 
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt_insert = $conn->prepare($sql_insert);
        $stmt_insert->bind_param("iiiisssds", $usuario_id, $bus_id, $empresa_id, $ruta_id, $fecha_inicio, $fecha_fin, $tipo_servicio, $costo_total, $observaciones);
        
        if ($stmt_insert->execute()) {
            $_SESSION['mensaje'] = "¡Reserva creada exitosamente!";
            $_SESSION['tipo_mensaje'] = "success";
            header("Location: ./reservas.php");
            exit();
        } else {
            $mensaje = "Error al crear la reserva";
            $tipo_mensaje = "danger";
        }
    } else {
        $mensaje = implode("<br>", $errores);
        $tipo_mensaje = "danger";
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservar Bus - 2Work</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../public/assets/css/style.css">
</head>

<body>
    <?php include 'layout/header.php'; ?>

    <section class="py-5">
        <div class="container">
            <div class="row">
                <!-- Información del Bus -->
                <div class="col-lg-4 mb-4">
                    <div class="card border-0 shadow sticky-top" style="top: 20px;">
                        <img src="../public/<?php echo htmlspecialchars($bus['imagen']); ?>" class="card-img-top"
                            alt="<?php echo htmlspecialchars($bus['nombre']); ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($bus['nombre']); ?></h5>
                            <p class="text-muted mb-3"><?php echo htmlspecialchars($bus['codigo']); ?></p>

                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span><i class="bi bi-people-fill text-primary"></i> Capacidad:</span>
                                    <strong><?php echo $bus['capacidad']; ?> pasajeros</strong>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span><i class="bi bi-currency-dollar text-success"></i> Costo por km:</span>
                                    <strong>₡<?php echo number_format($bus['costo_km'], 0); ?></strong>
                                </div>
                            </div>

                            <?php if ($bus['descripcion']): ?>
                            <p class="text-muted small"><?php echo htmlspecialchars($bus['descripcion']); ?></p>
                            <?php endif; ?>

                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i>
                                <strong>Nota:</strong> El costo se calculará automáticamente según la ruta seleccionada.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Formulario de Reserva -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow">
                        <div class="card-header bg-primary text-white py-4">
                            <h3 class="mb-0">
                                <i class="bi bi-calendar-check"></i> Formulario de Reserva
                            </h3>
                        </div>
                        <div class="card-body p-4">
                            <?php if (!empty($mensaje)): ?>
                            <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible fade show">
                                <i
                                    class="bi bi-<?php echo $tipo_mensaje == 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill'; ?>"></i>
                                <?php echo $mensaje; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                            <?php endif; ?>

                            <form method="POST" action="">
                                <!-- Tipo de Servicio -->
                                <div class="mb-4">
                                    <label class="form-label">Tipo de servicio *</label>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="tipo_servicio"
                                                    id="mensual" value="mensual" checked>
                                                <label class="form-check-label" for="mensual">
                                                    <strong>Mensual</strong><br>
                                                    <small class="text-muted">Servicio diario por 1 mes</small>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="tipo_servicio"
                                                    id="especial" value="especial">
                                                <label class="form-check-label" for="especial">
                                                    <strong>Especial</strong><br>
                                                    <small class="text-muted">Evento único</small>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="tipo_servicio"
                                                    id="diario" value="diario">
                                                <label class="form-check-label" for="diario">
                                                    <strong>Diario</strong><br>
                                                    <small class="text-muted">Servicio por día</small>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Fecha de Inicio -->
                                <div class="mb-3">
                                    <label for="fecha_inicio" class="form-label">Fecha de inicio *</label>
                                    <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio"
                                        min="<?php echo date('Y-m-d'); ?>" required>
                                    <small class="text-muted">La fecha de finalización será 1 mes después</small>
                                </div>

                                <!-- Empresa -->
                                <div class="mb-3">
                                    <label for="empresa_id" class="form-label">Empresa (Opcional)</label>
                                    <select class="form-select" id="empresa_id" name="empresa_id">
                                        <option value="">Selecciona una empresa</option>
                                        <?php foreach ($empresas as $empresa): ?>
                                        <option value="<?php echo $empresa['id']; ?>">
                                            <?php echo htmlspecialchars($empresa['nombre']); ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <small class="text-muted">¿Para qué empresa laboras?</small>
                                </div>

                                <!-- Ruta -->
                                <div class="mb-3">
                                    <label for="ruta_id" class="form-label">Ruta (Opcional)</label>
                                    <select class="form-select" id="ruta_id" name="ruta_id">
                                        <option value="">Selecciona una ruta</option>
                                        <?php foreach ($rutas as $ruta): ?>
                                        <option value="<?php echo $ruta['id']; ?>"
                                            data-distancia="<?php echo $ruta['distancia_km']; ?>">
                                            <?php echo htmlspecialchars($ruta['nombre']); ?>
                                            (<?php echo htmlspecialchars($ruta['origen'] . ' → ' . $ruta['destino']); ?>)
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <small class="text-muted">Selecciona la ruta de tu trayecto</small>
                                </div>

                                <!-- Costo Estimado -->
                                <div class="mb-3">
                                    <div class="alert alert-success" id="costoEstimado" style="display: none;">
                                        <strong>Costo estimado mensual:</strong>
                                        <span class="h4 mb-0">₡<span id="costoValor">0</span></span>
                                        <small class="d-block mt-2">
                                            Basado en 2 viajes diarios (ida y vuelta) durante 22 días laborales
                                        </small>
                                    </div>
                                </div>

                                <!-- Observaciones -->
                                <div class="mb-4">
                                    <label for="observaciones" class="form-label">Observaciones</label>
                                    <textarea class="form-control" id="observaciones" name="observaciones" rows="3"
                                        placeholder="Agrega cualquier información adicional..."></textarea>
                                </div>

                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="bi bi-check-circle"></i> Confirmar Reserva
                                    </button>
                                    <a href="menu.php" class="btn btn-outline-secondary">
                                        <i class="bi bi-arrow-left"></i> Volver a la flotilla
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'layout/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Calcular costo estimado
    const costoPorKm = <?php echo $bus['costo_km']; ?>;
    const rutaSelect = document.getElementById('ruta_id');
    const tipoServicio = document.querySelectorAll('input[name="tipo_servicio"]');
    const costoEstimado = document.getElementById('costoEstimado');
    const costoValor = document.getElementById('costoValor');

    function calcularCosto() {
        const selectedOption = rutaSelect.options[rutaSelect.selectedIndex];
        const distancia = parseFloat(selectedOption.dataset.distancia) || 0;
        const tipoSeleccionado = document.querySelector('input[name="tipo_servicio"]:checked').value;

        if (distancia > 0 && tipoSeleccionado === 'mensual') {
            const costo = distancia * costoPorKm * 2 * 22; // 2 viajes diarios * 22 días
            costoValor.textContent = costo.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
            costoEstimado.style.display = 'block';
        } else {
            costoEstimado.style.display = 'none';
        }
    }

    rutaSelect.addEventListener('change', calcularCosto);
    tipoServicio.forEach(radio => {
        radio.addEventListener('change', calcularCosto);
    });
    </script>
</body>

</html>