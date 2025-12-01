<!-- includes/footer.php -->
<?php 
$base_url2 = '/2work/views/';
?>

<footer class="bg-dark text-white pt-5 pb-3">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5 class="mb-3">
                    <i class="bi bi-bus-front-fill me-2"></i>2Work
                </h5>
                <p>Transporte empresarial de lujo para empresas comprometidas con el bienestar de sus colaboradores.</p>
                <div class="social-links mt-3">
                    <a href="https://facebook.com/2work" class="text-white me-3" target="_blank">
                        <i class="bi bi-facebook fs-4"></i>
                    </a>
                    <a href="https://instagram.com/2work" class="text-white me-3" target="_blank">
                        <i class="bi bi-instagram fs-4"></i>
                    </a>
                    <a href="https://twitter.com/2work" class="text-white me-3" target="_blank">
                        <i class="bi bi-twitter fs-4"></i>
                    </a>
                    <a href="https://linkedin.com/company/2work" class="text-white" target="_blank">
                        <i class="bi bi-linkedin fs-4"></i>
                    </a>
                </div>
            </div>
            <div class="col-md-2 mb-4">
                <h5 class="mb-3">Navegación</h5>
                <ul class="list-unstyled">
                    <li><a href="index.php" class="text-white-50 text-decoration-none">Inicio</a></li>
                    <li><a href="<?php echo $base_url2; ?>acerca.php" class="text-white-50 text-decoration-none">Acerca
                            de</a></li>
                    <li><a href="<?php echo $base_url2; ?>servicios.php"
                            class="text-white-50 text-decoration-none">Servicios</a></li>
                    <li><a href="<?php echo $base_url2; ?>flotilla.php"
                            class="text-white-50 text-decoration-none">Flotilla</a></li>
                </ul>
            </div>
            <div class="col-md-3 mb-4">
                <h5 class="mb-3">Servicios</h5>
                <ul class="list-unstyled">
                    <li><a href="<?php echo $base_url2; ?>servicios.php#transporte"
                            class="text-white-50 text-decoration-none">Transporte
                            Diario</a></li>
                    <li><a href="<?php echo $base_url2; ?>servicios.php#mensual"
                            class="text-white-50 text-decoration-none">Pases
                            Mensuales</a>
                    </li>
                    <li><a href="<?php echo $base_url2; ?>servicios.php#especial"
                            class="text-white-50 text-decoration-none">Viajes
                            Especiales</a></li>
                    <li><a href="<?php echo $base_url2; ?>servicios.php#rastreo"
                            class="text-white-50 text-decoration-none">Rastreo GPS</a>
                    </li>
                </ul>
            </div>
            <div class="col-md-3 mb-4">
                <h5 class="mb-3">Contacto</h5>
                <ul class="list-unstyled text-white-50">
                    <li class="mb-2">
                        <i class="bi bi-geo-alt-fill"></i> San José, Costa Rica
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-telephone-fill"></i> +506 7075-5451
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-envelope-fill"></i> empresa.2work@gmail.com
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-clock-fill"></i> Lun - Vie: 6am - 8pm
                    </li>
                </ul>
            </div>
        </div>
        <hr class="bg-white">
        <div class="row">
            <div class="col-md-6 text-center text-md-start">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> 2Work. Todos los derechos reservados.</p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <a href="#" class="text-white-50 text-decoration-none me-3">Términos y Condiciones</a>
                <a href="#" class="text-white-50 text-decoration-none">Política de Privacidad</a>
            </div>
        </div>
    </div>
</footer>