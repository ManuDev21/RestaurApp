<?php
// includes/footer.php
?>

<footer class="bg-black text-secondary py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h4 class="text-warning"><i class="fas fa-utensils"></i> RestaurApp</h4>
                <p>La mejor experiencia culinaria, combinando tradición y modernidad. Ven y descubre el sabor que nos define.</p>
                <p>
                    <i class="fas fa-map-marker-alt me-2 text-warning"></i> UTVT Santa Maria Atasquillo, Lerma
                </p>
                <p>
                    <i class="fas fa-phone-alt me-2 text-warning"></i> 7228396472
                </p>
                <p>
                    <i class="fas fa-envelope me-2 text-warning"></i> contacto@restaurapp.com
                </p>
            </div>

            <div class="col-md-4 mb-4">
                <h5 class="text-warning">Navegación</h5>
                <ul class="list-unstyled">
                    <li><a href="#inicio" class="text-secondary text-decoration-none">Inicio</a></li>
                    <li><a href="#nosotros" class="text-secondary text-decoration-none">Nosotros</a></li>
                    <li><a href="#paquetes" class="text-secondary text-decoration-none">Paquetes</a></li>
                    <li><a href="#reservar" class="text-secondary text-decoration-none">Reservar</a></li>
                    <li><a href="#blog" class="text-secondary text-decoration-none">Blog</a></li>
                </ul>
            </div>

            <div class="col-md-4 mb-4">
                <h5 class="text-warning">Síguenos</h5>
                <p>Mantente conectado con nosotros en redes sociales.</p>
                <div>
                    <a href="https://www.facebook.com/manu.rodriguez.879507" class="btn btn-outline-warning btn-lg me-2"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com/manu.rodri2/" class="btn btn-outline-warning btn-lg me-2"><i class="fab fa-instagram"></i></a>
                    <a href="https://wa.me/7228396472" target="_blank" class="btn btn-outline-warning btn-lg"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
        </div>
        <hr class="border-secondary">
        <div class="text-center">
            <p>&copy; <?php echo date('Y'); ?> RestaurApp Todos los derechos reservados | Manuel Rodriguez Calderón y Jonathan Anduaga Gonzalez</p>
        </div>
    </div>
</footer>


<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js" integrity="sha512-Ixzuzfxv1EqafeQlTCufWfaC6fulfnz+q74KSKLeftA2PBGJPgZSvEHVQATFMTsGDgUfCCsAH5unLviVilGdwQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script src="https://unpkg.com/bootstrap-table@1.22.4/dist/bootstrap-table.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>


<script src="assets/js/main.js"></script>
<script src="assets/js/auth.js"></script>
<script src="assets/js/carrito.js"></script>
<script src="assets/js/reservas.js"></script>

<script>
    AOS.init({
        duration: 800,  
        once: true,    
        offset: 50      
    });
</script>

</body>
</html>