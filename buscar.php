<?php
include 'connection.php';

$termino = isset($_GET['query']) ? mysqli_real_escape_string($con, $_GET['query']) : '';

$query = "SELECT p.id, p.nombre, p.precio, i.url_imagen 
          FROM productos p 
          JOIN imagenes_productos i ON p.id = i.producto_id 
          WHERE p.nombre LIKE '%$termino%'
          GROUP BY p.id";

$result = mysqli_query($con, $query);
$productos = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $productos[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultados de búsqueda</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <!-- Logo H&M -->
        <a class="navbar-brand" href="index.php">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/53/H%26M-Logo.svg/1280px-H%26M-Logo.svg.png" alt="H&M" width="50">
        </a>

        <!-- Botón del menú principal -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Contenido del menú -->
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="jeans.php">Jeans</a></li>
                <li class="nav-item"><a class="nav-link" href="blusas.php">Blusas</a></li>
                <li class="nav-item"><a class="nav-link" href="chamarras.php">Chamarras</a></li>
                <li class="nav-item"><a class="nav-link" href="vestidos.php">Vestidos</a></li>
            </ul>

            <!-- Segundo Menú con Íconos a la derecha -->
            <ul class="navbar-nav ms-auto">
			<li class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#searchBox" role="button">
                    <span class="material-symbols-outlined">search</span>
                </a>


                <li class="nav-item">
                    <a class="nav-link" href="favoritos.php">
                        <span class="material-symbols-outlined">favorite</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#carritoModal">
                        <span class="material-symbols-outlined">shopping_bag</span>
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<!-- Campo de búsqueda funcional -->
<div class="container mt-2">
    <form class="d-flex" action="buscar.php" method="GET">
        <input class="form-control me-2" type="search" name="query" placeholder="Buscar productos..." value="<?php echo htmlspecialchars($termino); ?>" aria-label="Search" required>
        <button class="btn btn-outline-dark" type="submit">Buscar</button>
    </form>
</div>


<!-- Modal del Carrito -->
<div class="modal fade" id="carritoModal" tabindex="-1" aria-labelledby="carritoModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="carritoModalLabel">Tu Carrito</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>¡Tu carrito está vacío!</p>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" onclick="window.location.href='compras.php'">Ir al Carrito</button>
            </div>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<h1 class="text-center mb-4">Resultados de búsqueda</h1>

<div class="container">
    <div class="row">
        <?php if (empty($productos)): ?>
            <p class="text-center">No se encontraron resultados para "<?php echo htmlspecialchars($termino); ?>"</p>
        <?php else: ?>
            <?php foreach ($productos as $producto): ?>
                <div class="col-md-3">
                    <div class="card">
                        <img src="<?php echo $producto['url_imagen']; ?>" class="card-img-top" alt="<?php echo $producto['nombre']; ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $producto['nombre']; ?></h5>
                            <p class="card-text">$<?php echo number_format($producto['precio'], 2); ?></p>
                            <a href="detalle.php?id=<?php echo $producto['id']; ?>" class="btn btn-primary">Ver detalles</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

</body>
</html>

