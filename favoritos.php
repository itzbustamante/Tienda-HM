<?php
session_start();
include("connection.php");
include("functions.php");
include("favoritos_function.php");

$user_data = check_login($con);
$favoritos = obtenerFavoritos($con, $user_data['user_id']);

include 'header.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tus Favoritos</title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
    <style>
        .btn-favorito .material-symbols-outlined {
            font-variation-settings: 'FILL' 0;
            transition: all 0.3s ease;
        }
        
        .btn-favorito.favorito-activo .material-symbols-outlined {
            font-variation-settings: 'FILL' 1;
            color: #dc3545;
        }
        
        .card {
            transition: transform 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Tus Favoritos</h1>
        
        <?php if(empty($favoritos)): ?>
            <div class="alert alert-info">
                <p>No tienes productos favoritos aún.</p>
                <a href="index.php" class="btn btn-primary">Explorar productos</a>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach($favoritos as $producto): ?>
                    <div class="col-md-3 mb-4">
                        <div class="card h-100">
                            <img src="<?= htmlspecialchars($producto['url_imagen']) ?>" class="card-img-top" alt="<?= htmlspecialchars($producto['nombre']) ?>">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?= htmlspecialchars($producto['nombre']) ?></h5>
                                <p class="card-text">$<?= number_format($producto['precio'], 2) ?></p>
                                <div class="mt-auto d-flex justify-content-between">
                                    <button class="btn btn-primary btn-agregar-carrito" data-id="<?= $producto['id'] ?>">
                                        Agregar al carrito
                                    </button>
                                    <button class="btn btn-outline-danger btn-favorito favorito-activo" data-id="<?= $producto['id'] ?>">
                                        <span class="material-symbols-outlined">favorite</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function() {
        // Manejar clic en botón de favorito
        $(document).on('click', '.btn-favorito', function() {
            const productoId = $(this).data('id');
            const esFavorito = $(this).hasClass('favorito-activo');
            const boton = $(this);
            
            $.ajax({
                url: 'manejar_favorito.php',
                method: 'POST',
                data: { 
                    id: productoId,
                    accion: esFavorito ? 'eliminar' : 'agregar'
                },
                success: function(response) {
                    if(response === 'success') {
                        boton.toggleClass('favorito-activo');
                        
                        // Si estamos en la página de favoritos, eliminar el card si se quita de favoritos
                        if(esFavorito && window.location.pathname.includes('favoritos.php')) {
                            boton.closest('.col-md-3').fadeOut(300, function() {
                                $(this).remove();
                                
                                // Mostrar mensaje si no quedan favoritos
                                if($('.col-md-3').length === 0) {
                                    $('.row').html(`
                                        <div class="col-12">
                                            <div class="alert alert-info">
                                                <p>No tienes productos favoritos aún.</p>
                                                <a href="index.php" class="btn btn-primary">Explorar productos</a>
                                            </div>
                                        </div>
                                    `);
                                }
                            });
                        }
                    }
                },
                error: function() {
                    alert('Error al procesar tu solicitud');
                }
            });
        });
    });
    </script>
</body>
</html>

<?php include 'footer.php'; ?>