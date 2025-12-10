<?php 
// index.php
include 'includes/conexion.php'; // Conexión $pdo
include 'includes/header.php'; // Carga sesión, CDNs, <body>
include 'includes/navbar.php'; // Carga el navbar
?>

<section id="inicio" class="d-flex align-items-center justify-content-center text-center text-white" style="min-height: 100vh; background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.7)), url('assets/img/hero/hero1.webp') no-repeat center center; background-size: cover;">
    <div class="container">
        <h1 class="display-1 fw-bold text-warning" data-aos="fade-down" data-aos-delay="100">
            RestaurApp
        </h1>
        <p class="lead fs-3 my-4" data-aos="fade-up" data-aos-delay="300">
            El arte de la buena comida, directo a tu mesa.
        </p>
        <a href="#reservar" class="btn btn-warning btn-lg text-dark fw-bold px-5 py-3" data-aos="zoom-in" data-aos-delay="500">
            Reservar Ahora
        </a>
    </div>
</section>

<section id="nosotros" class="py-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="display-4">Sobre Nosotros</h2>
            <p class="lead text-secondary">Conoce nuestra historia y pasión por la gastronomía.</p>
        </div>

        <div class="row align-items-center mb-5">
            <div class="col-md-6" data-aos="fade-right">
                <img src="img/OIP.webp" width="600px" alt="Interior del restaurante" class="img-fluid rounded shadow-lg">
            </div>
            <div class="col-md-6" data-aos="fade-left">
                <h3>Quiénes Somos</h3>
                <p>En RestaurApp somos una plataforma dedicada a optimizar la experiencia gastronómica conectando restaurantes con clientes de manera rápida, práctica y eficiente. Creemos en la tecnología como herramienta clave para mejorar los procesos de pedido, servicio y administración, ofreciendo una solución moderna para negocios que desean crecer.</p>
            </div>
        </div>

        <div class="row align-items-center mb-5">
            <div class="col-md-6 order-md-2" data-aos="fade-left">
                <img src="https://images.unsplash.com/photo-1559339352-11d035aa65de?fit=crop&w=800&q=80" alt="Nuestro Chef" class="img-fluid rounded shadow-lg">
            </div>
            <div class="col-md-6 order-md-1" data-aos="fade-right">
                <h3>Nuestra Misión</h3>
                <p><strong>Misión: </strong>Brindar a restaurantes y comensales una herramienta digital sencilla, accesible y eficiente que facilite la gestión de pedidos, reservas y atención al cliente, permitiendo a los negocios mejorar su operación y ofrecer experiencias culinarias de mayor calidad.</p>
                
            </div>
        </div>

        <div class="row align-items-center mb-5">
            <div class="col-md-6" data-aos="fade-right">
                <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?fit=crop&w=800&q=80" alt="Interior del restaurante" class="img-fluid rounded shadow-lg">
            </div>
            <div class="col-md-6" data-aos="fade-left">
                <h3>Nuestra Visión</h3>
                <p><strong>Visión: </strong>Ser la aplicación líder en transformación digital para restaurantes, reconocida por impulsar el crecimiento de negocios gastronómicos y ofrecer a los usuarios una experiencia cómoda, intuitiva y satisfactoria al momento de ordenar y disfrutar su comida.</p>
            </div>
        </div>
        
        </div>
</section>

<section id="paquetes" class="py-5 bg-black">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="display-4">Nuestros Paquetes</h2>
            <p class="lead text-secondary">Elige tu favorito y añádelo al carrito.</p>
        </div>

        <div class="row g-4">
            <?php
            try {
                
                $stmt = $pdo->query("SELECT * FROM paquetes ORDER BY precio DESC LIMIT 6");
                $delay = 100; 

                while ($paquete = $stmt->fetch()) {
                    
                    $imagen_url = 'assets/img/paquetes/' . htmlspecialchars($paquete['imagen']);
                    if (empty($paquete['imagen']) || !file_exists($imagen_url)) {
                        $imagen_url = 'https://via.placeholder.com/400x300.png?text=RestaurApp';
                    }
            ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                <div class="card h-100 bg-dark text-light border-warning shadow">
                    <img src="<?php echo $imagen_url; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($paquete['nombre']); ?>" style="height: 250px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-warning"><?php echo htmlspecialchars($paquete['nombre']); ?></h5>
                        <p class="card-text text-secondary"><?php echo htmlspecialchars($paquete['descripcion']); ?></p>
                        <h4 class="text-warning mt-auto mb-3">$<?php echo number_format($paquete['precio'], 2); ?></h4>
                        <button class="btn btn-warning btn-add-cart" 
                                data-id="<?php echo $paquete['id']; ?>"
                                data-nombre="<?php echo htmlspecialchars($paquete['nombre']); ?>"
                                data-precio="<?php echo $paquete['precio']; ?>"
                                data-imagen="<?php echo $imagen_url; ?>">
                            <i class="fas fa-cart-plus me-2"></i> Agregar al Carrito
                        </button>
                    </div>
                </div>
            </div>
            <?php
                    $delay += 100; 
                }
            } catch (PDOException $e) {
                echo "<p class='text-danger text-center'>Error al cargar los paquetes: " . $e->getMessage() . "</p>";
            }
            ?>
        </div>
    </div>
</section>

<section id="reservar" class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <h2 class="display-4">Haz tu Reserva</h2>
                <p class="lead text-secondary">Asegura tu mesa para una ocasión especial. Llena el formulario y te confirmaremos a la brevedad.</p>
                <img src="https://images.unsplash.com/photo-1552566626-52f8b828add9?fit=crop&w=800&q=80" alt="Ambiente de reserva" class="img-fluid rounded shadow-lg d-none d-lg-block">
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="card bg-dark border-warning shadow">
                    <div class="card-body p-5">
                        <form id="formReserva">
                            <div class="mb-3">
                                <label for="reserva_nombre" class="form-label">Nombre Completo</label>
                                <input type="text" class="form-control" id="reserva_nombre" name="nombre" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="reserva_correo" class="form-label">Correo</label>
                                    <input type="email" class="form-control" id="reserva_correo" name="correo" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="reserva_telefono" class="form-label">Teléfono</label>
                                    <input type="tel" class="form-control" id="reserva_telefono" name="telefono" required>
                                </div>
                            </div>
                             <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="reserva_fecha" class="form-label">Fecha</label>
                                    <input type="date" class="form-control" id="reserva_fecha" name="fecha" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="reserva_hora" class="form-label">Hora</label>
                                    <input type="time" class="form-control" id="reserva_hora" name="hora" required>
                                </div>
                            </div>
                             <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="reserva_personas" class="form-label">N° de Personas</label>
                                    <input type="number" class="form-control" id="reserva_personas" name="personas" min="1" max="20" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="reserva_evento" class="form-label">Tipo de Evento</label>
                                    <select class="form-select bg-dark text-light" id="reserva_evento" name="tipo_evento">
                                        <option value="Cena Regular">Cena Regular</option>
                                        <option value="Cumpleaños">Cumpleaños</option>
                                        <option value="Aniversario">Aniversario</option>
                                        <option value="Negocios">Negocios</option>
                                        <option value="Otro">Otro</option>
                                    </select>
                                </div>
                            </div>
                            <div class="d-grid mt-3">
                                <button type="submit" class="btn btn-warning btn-lg">Enviar Solicitud</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="reseñas" class="py-5 bg-black">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="display-4">Lo que dicen nuestros clientes</h2>
        </div>

        <div id="carouselReseñas" class="carousel slide" data-bs-ride="carousel" data-aos="zoom-in-up">
            <div class="carousel-inner">
                <?php
                try {
                   
                    $stmt = $pdo->query("SELECT * FROM reseñas WHERE aprobada = 1 ORDER BY fecha DESC LIMIT 5");
                    $reseñas = $stmt->fetchAll();
                    
                    if (count($reseñas) > 0) {
                        foreach ($reseñas as $key => $reseña) {
                            $activeClass = ($key == 0) ? 'active' : ''; 
                ?>
                <div class="carousel-item <?php echo $activeClass; ?>">
                    <div class="d-flex justify-content-center">
                        <div class="col-lg-8 text-center">
                            <div class="stars mb-2">
                                <?php for($i = 0; $i < $reseña['calificacion']; $i++): ?>
                                    <i class="fas fa-star text-warning"></i>
                                <?php endfor; ?>
                                <?php for($i = $reseña['calificacion']; $i < 5; $i++): ?>
                                    <i class="far fa-star text-warning"></i>
                                <?php endfor; ?>
                            </div>
                            <p class="fs-4 fst-italic">"<?php echo htmlspecialchars($reseña['comentario']); ?>"</p>
                            <h5 class="fw-bold mt-3 text-warning">- <?php echo htmlspecialchars($reseña['nombre']); ?></h5>
                        </div>
                    </div>
                </div>
                <?php
                        }
                    } else {
                        echo '<div class="carousel-item active"><p class="text-center text-secondary">Aún no hay reseñas. ¡Sé el primero!</p></div>';
                    }
                } catch (PDOException $e) {
                    echo '<div class="carousel-item active"><p class="text-center text-danger">Error al cargar reseñas.</p></div>';
                }
                ?>
            </div>
            
            <?php if (count($reseñas) > 1): ?>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselReseñas" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselReseñas" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
            </button>
            <?php endif; ?>
        </div>
        
        <div class="row justify-content-center mt-5">
            <div class="col-lg-6" data-aos="fade-up">
                <h4 class="text-center text-warning mb-3">Déjanos tu opinión</h4>
                <form id="formReseña">
                    <div class="mb-3">
                        <label for="reseña_nombre" class="form-label">Tu Nombre</label>
                        <input type="text" class="form-control" id="reseña_nombre" name="nombre" required>
                    </div>
                    <div class="mb-3">
                        <label for="reseña_calificacion" class="form-label">Calificación (Estrellas)</label>
                        <select class="form-select bg-dark text-light" id="reseña_calificacion" name="calificacion" required>
                            <option value="">Elige una calificación...</option>
                            <option value="5">⭐⭐⭐⭐⭐ (Excelente)</option>
                            <option value="4">⭐⭐⭐⭐ (Bueno)</option>
                            <option value="3">⭐⭐⭐ (Regular)</option>
                            <option value="2">⭐⭐ (Malo)</option>
                            <option value="1">⭐ (Pésimo)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                         <label for="reseña_comentario" class="form-label">Comentario</label>
                        <textarea class="form-control" id="reseña_comentario" name="comentario" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-outline-warning w-100">Enviar Reseña</button>
                </form>
            </div>
        </div>
    </div>
</section>

<section id="galeria" class="py-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="display-4">Galería</h2>
            <p class="lead text-secondary">Un vistazo a nuestros platillos y ambiente.</p>
        </div>
        <div class="row g-4">
            <?php 
            $galeria_imgs = [
                'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?fit=crop&w=600&q=80',
                'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?fit=crop&w=600&q=80',
                'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?fit=crop&w=600&q=80',
                'https://images.unsplash.com/photo-1484723091739-30a097e8f929?fit=crop&w=600&q=80',
                'img/h.webp',
                'https://images.unsplash.com/photo-1473093295043-cdd812d0e601?fit=crop&w=600&q=80'
            ];
            foreach ($galeria_imgs as $i => $img):
            ?>
            <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="<?php echo $i * 100; ?>">
                <a href="<?php echo $img; ?>" data-lightbox="galeria" data-title="Platillo <?php echo $i+1; ?>">
                    <img src="<?php echo $img; ?>" alt="Foto de galería" class="img-fluid rounded shadow-lg" style="height: 300px; width: 100%; object-fit: cover;">
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="blog" class="py-5 bg-black">
    <div class="container">
         <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="display-4">Nuestro Blog</h2>
            <p class="lead text-secondary">Noticias, recetas y artículos de interés.</p>
        </div>
        <div class="row g-4">
            <?php
            try {
                // Consultar últimas 3 entradas del blog
                $stmt = $pdo->query("SELECT * FROM blog ORDER BY fecha DESC LIMIT 3");
                $delay = 100;

                while ($entrada = $stmt->fetch()) {
                    $imagen_url = 'assets/img/blog/' . htmlspecialchars($entrada['imagen']);
                    if (empty($entrada['imagen']) || !file_exists($imagen_url)) {
                        $imagen_url = 'https://via.placeholder.com/400x300.png?text=Blog';
                    }
                    // Acortar descripción
                    $descripcion = (strlen($entrada['descripcion']) > 100) ? substr($entrada['descripcion'], 0, 100) . '...' : $entrada['descripcion'];
            ?>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                <div class="card h-100 bg-dark text-light border-warning shadow">
                    <img src="<?php echo $imagen_url; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($entrada['titulo']); ?>" style="height: 250px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <small class="text-secondary"><?php echo date('d M, Y', strtotime($entrada['fecha'])); ?></small>
                        <h5 class="card-title text-warning mt-2"><?php echo htmlspecialchars($entrada['titulo']); ?></h5>
                        <p class="card-text text-secondary"><?php echo htmlspecialchars($descripcion); ?></p>
                        <a href="blog_entrada.php?id=<?php echo $entrada['id']; ?>" class="btn btn-outline-warning mt-auto">Leer Más</a>
                    </div>
                </div>
            </div>
            <?php
                    $delay += 100;
                }
            } catch (PDOException $e) {
                echo "<p class='text-danger text-center'>Error al cargar el blog.</p>";
            }
            ?>
        </div>
    </div>
</section>

<section id="contacto" class="py-5">
    <div class="container">
         <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="display-4">Contacto</h2>
            <p class="lead text-secondary">¿Preguntas? ¿Sugerencias? Escríbenos.</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8" data-aos="fade-up">
                <div class="card bg-dark border-warning shadow">
                    <div class="card-body p-5">
                        <form id="formContacto">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="contact_nombre" class="form-label">Nombre</label>
                                    <input type="text" class="form-control" id="contact_nombre" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="contact_correo" class="form-label">Correo</label>
                                    <input type="email" class="form-control" id="contact_correo" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="contact_asunto" class="form-label">Asunto</label>
                                <input type="text" class="form-control" id="contact_asunto" required>
                            </div>
                            <div class="mb-3">
                                <label for="contact_mensaje" class="form-label">Mensaje</label>
                                <textarea class="form-control" id="contact_mensaje" rows="5" required></textarea>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-warning btn-lg">Enviar Mensaje</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<?php 
include 'includes/footer.php'; 
?>