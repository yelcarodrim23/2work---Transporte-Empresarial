<!-- includes/header.php -->
<?php
// Detectar la ruta base del proyecto
$base_url = '/2work/'; // Cambia esto si tu carpeta se llama diferente
$base_url2 = '/2work/views/'; // Cambia esto si tu carpeta se llama diferente
$base_url3 = '/2work/config/'; // Cambia esto si tu carpeta se llama diferente
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="<?php echo $base_url; ?>index.php">
            <i class="bi bi-bus-front-fill me-2 fs-3"></i>
            <span class="fw-bold">2Work</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $base_url; ?>index.php">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $base_url2; ?>acerca.php">Acerca de</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $base_url2; ?>servicios.php">Servicios</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $base_url2; ?>flotilla.php">Flotilla</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $base_url2; ?>ubicacion.php">Ubicación</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $base_url2; ?>contacto.php">Contacto</a>
                </li>
                <?php if(isset($_SESSION['usuario_id'])): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?php echo $base_url2; ?>perfil.php"><i
                                    class="bi bi-person"></i> Mi Perfil</a></li>
                        <li><a class="dropdown-item" href="<?php echo $base_url2; ?>reservas.php"><i
                                    class="bi bi-calendar-check"></i> Mis Reservas</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="<?php echo $base_url3; ?>logout.php"><i
                                    class="bi bi-box-arrow-right"></i> Cerrar Sesión</a></li>
                    </ul>
                </li>
                <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $base_url2; ?>login.php"><i
                            class="bi bi-box-arrow-in-right"></i> Iniciar Sesión</a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-primary ms-2" href="<?php echo $base_url2; ?>registro.php">Registrarse</a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>