<?php 
// blog_entrada.php
include 'includes/conexion.php'; 

// Validar que el ID exista y sea numérico
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php#blog');
    exit;
}

$id_blog = $_GET['id'];
$entrada = null;

try {
    // Obtener la entrada de blog específica
    $stmt = $pdo->prepare("SELECT * FROM blog WHERE id = ?");
    $stmt->execute([$id_blog]);
    $entrada = $stmt->fetch();

    // Si no se encuentra la entrada, redirigir
    if (!$entrada) {
        header('Location: index.php#blog');
        exit;
    }
} catch (PDOException $e) {
    die("Error al cargar la entrada del blog: " . $e->getMessage());
}

// Cargar la cabecera
include 'includes/header.php'; 
include 'includes/navbar.php'; 

// Determinar la URL de la imagen
$imagen_url = 'assets/img/blog/' . htmlspecialchars($entrada['imagen']);
if (empty($entrada['imagen']) || !file_exists($imagen_url)) {
    $imagen_url = 'https://via.placeholder.com/1200x400.png?text=RestaurApp+Blog';
}
?>

<div class="container" style="padding-top: 150px; padding-bottom: 100px;">
    <div class="row justify-content-center">
        <div class="col-lg-10" data-aos="fade-up">

            <img src="<?php echo $imagen_url; ?>" alt="<?php echo htmlspecialchars($entrada['titulo']); ?>" class="img-fluid rounded shadow-lg mb-4" style="width: 100%; height: 400px; object-fit: cover;">

            <h1 class="display-4 text-warning mb-3">
                <?php echo htmlspecialchars($entrada['titulo']); ?>
            </h1>

            <p class="text-secondary fst-italic">
                Publicado el: <?php echo date('d \d\e F, Y', strtotime($entrada['fecha'])); ?>
            </p>

            <hr class="border-warning">

            <div class="fs-5 mt-4 text-light">
                <?php 
                // Usamos nl2br para respetar los saltos de línea guardados en la BBDD
                echo nl2br(htmlspecialchars($entrada['descripcion'])); 
                ?>
            </div>

            <div class="text-center mt-5">
                <a href="index.php#blog" class="btn btn-outline-warning btn-lg">
                    <i class="fas fa-arrow-left me-2"></i> Volver al Blog
                </a>
            </div>

        </div>
    </div>
</div>

<?php 
include 'includes/footer.php'; // Carga JS y cierra </html>
?>