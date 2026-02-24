<?php 
session_start();
include("connection.php");
include("functions.php");

$user_data = check_login($con);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras - H&M</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/53/H%26M-Logo.svg/1280px-H%26M-Logo.svg.png" alt="H&M" width="50">
        </a>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="jeans.php">Jeans</a></li>
                <li class="nav-item"><a class="nav-link" href="blusas.php">Blusas</a></li>
                <li class="nav-item"><a class="nav-link" href="chamarras.php">Chamarras</a></li>
                <li class="nav-item"><a class="nav-link" href="vestidos.php">Vestidos</a></li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#carritoModal">
                        <span class="material-symbols-outlined">shopping_bag</span>
                        <span class="badge bg-danger">
                            <?php 
                            $total = 0;
                            if(isset($_SESSION['carrito'])) {
                                foreach($_SESSION['carrito'] as $item) {
                                    $total += is_array($item) ? $item['cantidad'] : $item;
                                }
                            }
                            echo $total;
                            ?>
                        </span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h1 class="mb-4">Tu Carrito de Compras</h1>
    
    <?php if (isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])): ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total = 0;
                    foreach ($_SESSION['carrito'] as $id_producto => $item):
                        $producto_id = is_array($item) ? $item['id'] : $id_producto;
                        $cantidad = is_array($item) ? $item['cantidad'] : $item;
                        
                        $query = "SELECT p.id, p.nombre, p.precio, i.url_imagen 
                                FROM productos p 
                                JOIN imagenes_productos i ON p.id = i.producto_id 
                                WHERE p.id = $producto_id
                                GROUP BY p.id";
                        $result = mysqli_query($con, $query);
                        $producto = mysqli_fetch_assoc($result);
                        
                        if ($producto):
                            $subtotal = $producto['precio'] * $cantidad;
                            $total += $subtotal;
                    ?>
                            <tr>
                                <td>
                                    <img src="<?php echo $producto['url_imagen']; ?>" width="50" class="me-2">
                                    <?php echo htmlspecialchars($producto['nombre']); ?>
                                </td>
                                <td>$<?php echo number_format($producto['precio'], 2); ?></td>
                                <td><?php echo $cantidad; ?></td>
                                <td>$<?php echo number_format($subtotal, 2); ?></td>
                            </tr>
                    <?php 
                        endif;
                    endforeach; 
                    ?>
                    <tr class="table-active">
                        <td colspan="3" class="text-end"><strong>Total</strong></td>
                        <td><strong>$<?php echo number_format($total, 2); ?></strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-between mt-4">
            <a href="index.php" class="btn btn-outline-secondary">Seguir comprando</a>
            <a href="checkout.php" class="btn btn-primary">Proceder al pago</a>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            <p>¡Tu carrito está vacío!</p>
            <a href="index.php" class="btn btn-primary">Ir a la tienda</a>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>