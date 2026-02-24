<?php
// Incluir la conexión a la base de datos
include 'connection.php';

// Consultar productos destacados
$query = "SELECT p.id, p.nombre, p.precio, p.stock, i.url_imagen 
          FROM productos p 
          JOIN imagenes_productos i ON p.id = i.producto_id 
          GROUP BY p.id
          LIMIT 8";

$result = mysqli_query($con, $query);
$productos = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $productos[] = $row;
    }
}
?>

<?php include 'header.php'; ?>

<!-- Banner -->
<header class="bg-dark text-white text-center py-5">
    <video width="100%" autoplay muted loop>
        <source src="https://image.hm.com/content/dam/global_campaigns/season_01/women/startpage-assets/wk12/1011A-5400538_1011A_SF_DROP_1_20_F_16x9-women-startpage-wk12.mp4" type="video/mp4">
    </video>
</header>

<!-- Sección de imágenes debajo del video -->
<div class="container-fluid px-0">
    <div class="row gx-0">
        <div class="col-md-6">
            <img src="https://image.hm.com/content/dam/global_campaigns/season_01/women/startpage-assets/wk12/DS21C-4x5-women-startpage-wk12.jpg?imwidth=1024" class="img-fluid w-100" alt="Imagen 1">
        </div>
        <div class="col-md-6">
            <img src="https://image.hm.com/content/dam/global_campaigns/season_01/women/startpage-assets/wk12/WS21D-4x5-women-startpage-wk12.jpg?imwidth=1024" class="img-fluid w-100" alt="Imagen 2">
        </div>
    </div>
</div>

<!-- Sección de productos destacados -->
<div class="container mt-5">
    <h2 class="text-center mb-4">Productos Destacados</h2>
    <div class="row">
        <?php foreach ($productos as $producto): ?>
            <div class="col-md-3 mb-4">
                <div class="card h-100">
                    <!-- Carrusel de imágenes para cada producto -->
                    <div id="carouselProducto<?php echo $producto['id']; ?>" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <?php
                            // Obtener todas las imágenes del producto
                            $id_producto = $producto['id'];
                            $query_img = "SELECT url_imagen FROM imagenes_productos WHERE producto_id = $id_producto";
                            $result_img = mysqli_query($con, $query_img);
                            
                            $active = true;
                            while ($img = mysqli_fetch_assoc($result_img)) {
                                echo '<div class="carousel-item ' . ($active ? 'active' : '') . '">';
                                echo '<img src="' . $img['url_imagen'] . '" class="d-block w-100" alt="Imagen">';
                                echo '</div>';
                                $active = false;
                            }
                            ?>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselProducto<?php echo $producto['id']; ?>" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselProducto<?php echo $producto['id']; ?>" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        </button>
                    </div>
                    
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $producto['nombre']; ?></h5>
                        <p class="card-text">$<?php echo number_format($producto['precio'], 2); ?></p>
                        <button class="btn btn-primary btn-agregar-carrito" data-id="<?= $producto['id'] ?>">
                            Agregar al carrito
                        </button>
                        <button class="btn btn-outline-secondary btn-favorito" data-id="<?php echo $producto['id']; ?>">
                            <span class="material-symbols-outlined">favorite</span>
                        </button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
// Función para agregar al carrito
$(document).on('click', '.btn-agregar-carrito', function() {
    var idProducto = $(this).data('id');
    $.ajax({
        url: 'agregar_carrito.php',
        method: 'GET',
        data: { id: idProducto },
        success: function(response) {
            if(response !== "Producto agregado al carrito") {
                alert(response); // Mostrar mensaje de error si hay
            }
            actualizarCarritoModal();
        }
    });
});

// Función para agregar a favoritos
$(document).on('click', '.btn-favorito', function() {
    <?php if(!isset($_SESSION['user_id'])): ?>
        $('#loginModal').modal('show');
    <?php else: ?>
        var idProducto = $(this).data('id');
        $.ajax({
            url: 'agregar_favorito.php',
            method: 'GET',
            data: { id: idProducto },
            success: function(response) {
                alert(response);
            }
        });
    <?php endif; ?>
});
</script>

<?php include 'footer.php'; ?>