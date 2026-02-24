<?php
include 'connection.php';

$categoria_id = 1; 

$query = "SELECT p.id, p.nombre, p.precio, i.url_imagen 
          FROM productos p 
          JOIN imagenes_productos i ON p.id = i.producto_id 
          WHERE p.categoria_id = $categoria_id
          GROUP BY p.id";

$result = mysqli_query($con, $query);
$productos = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $productos[] = $row;
    }
}
?>

<?php include 'header.php'; ?>

<h1 class="text-center mb-4"><?php echo ucfirst(basename($_SERVER['PHP_SELF'], '.php')); ?></h1>

<div class="container">
    <div class="row">
        <?php foreach ($productos as $producto): ?>
            <div class="col-md-3 mb-4">
                <div class="card h-100">
                    <div id="carouselProducto<?php echo $producto['id']; ?>" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <?php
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
        success: function() {
            actualizarCarritoModal();
        }
    });
});

// Función para agregar a favoritos
$(document).on('click', '.btn-favorito', function() {
    var idProducto = $(this).data('id');
    $.ajax({
        url: 'agregar_favorito.php',
        method: 'GET',
        data: { id: idProducto },
        success: function(response) {
            alert(response);
        }
    });
});
</script>

<?php include 'footer.php'; ?>