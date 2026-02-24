<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("connection.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>H&M - Tienda de Ropa</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="icon" href="https://upload.wikimedia.org/wikipedia/commons/thumb/5/53/H%26M-Logo.svg/1280px-H%26M-Logo.svg.png" type="image/x-icon">
    <link rel="shortcut icon" href="https://upload.wikimedia.org/wikipedia/commons/thumb/5/53/H%26M-Logo.svg/1280px-H%26M-Logo.svg.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<div id="notificaciones" class="position-fixed top-0 end-0 p-3" style="z-index: 1100; max-width: 350px;"></div>
<!-- Zona de notificaciones -->
<div id="notificaciones" class="position-fixed top-0 end-0 p-3" style="z-index: 1100"></div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/53/H%26M-Logo.svg/1280px-H%26M-Logo.svg.png" alt="H&M" width="50">
        </a>

        <!-- Botón del menú hamburguesa -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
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

            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="collapse" href="#searchBox" role="button">
                        <span class="material-symbols-outlined">search</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="favoritos.php">
                        <span class="material-symbols-outlined">favorite</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link shopping-cart" href="#" data-bs-toggle="modal" data-bs-target="#carritoModal">
                        <span class="material-symbols-outlined shopping-icon">shopping_bag</span>
                        <span id="carrito-count" class="animate__animated">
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
                <?php if(isset($_SESSION['user_id'])): ?>
                <li class="nav-item">
                    <a class="nav-link btn-logout" href="#">
                        <span class="material-symbols-outlined">logout</span>
                    </a>
                </li>
                <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">
                        <span class="material-symbols-outlined">login</span>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Campo de búsqueda -->
<div class="collapse container mt-2" id="searchBox">
    <form class="d-flex" action="buscar.php" method="GET">
        <input class="form-control me-2" type="search" name="query" placeholder="Buscar productos..." aria-label="Search" required>
        <button class="btn btn-outline-dark" type="submit">Buscar</button>
    </form>
</div>

<!-- Modal del Carrito -->
<div class="modal fade" id="carritoModal" tabindex="-1" aria-labelledby="carritoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="carritoModalLabel">Tu Carrito</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modal-body" style="overflow-y: auto; max-height: 70vh;">
                <?php include 'mostrar_carrito.php'; ?>
            </div>
            <div class="modal-footer d-flex flex-column flex-md-row">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Seguir comprando</button>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="compras.php" class="btn btn-primary">Finalizar compra</a>
                <?php else: ?>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#loginModal" data-bs-dismiss="modal">Iniciar sesión para comprar</button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Login -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="loginModalLabel">Iniciar Sesión</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="login.php">
                    <div class="mb-3">
                        <label for="user_name" class="form-label">Usuario</label>
                        <input type="text" class="form-control" id="user_name" name="user_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Iniciar Sesión</button>
                </form>
                <div class="mt-3 text-center">
                    <button class="btn btn-link" data-bs-toggle="modal" data-bs-target="#signupModal" data-bs-dismiss="modal">¿No tienes cuenta? Regístrate</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Registro -->
<div class="modal fade" id="signupModal" tabindex="-1" aria-labelledby="signupModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="signupModalLabel">Registrarse</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="signup.php">
                    <div class="mb-3">
                        <label for="user_name" class="form-label">Usuario</label>
                        <input type="text" class="form-control" id="user_name" name="user_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Registrarse</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Función para actualizar el modal del carrito
function actualizarCarritoModal() {
    $.ajax({
        url: 'mostrar_carrito.php',
        method: 'GET',
        success: function(response) {
            $('#modal-body').html(response);
            // Actualizar contador
            $.get('contador_carrito.php', function(data) {
                $('#carrito-count').text(data);
            });
        }
    });
}

// Actualizar carrito al abrir el modal
$('#carritoModal').on('show.bs.modal', function() {
    actualizarCarritoModal();
});
</script>

<script>
// Función básica para actualizar el contador
function actualizarContador() {
    $.get('contador_carrito.php', function(total) {
        $('#carrito-count').text(total).fadeIn();
    });
}

// Actualizar al hacer clic en "Agregar al carrito"
$(document).on('click', '.btn-agregar-carrito', function(e) {
    e.preventDefault();
    const boton = $(this);
    
    $.ajax({
        url: 'agregar_carrito.php',
        method: 'GET',
        data: { id: boton.data('id') },
        success: function() {
            actualizarContador();
        }
    });
});

// Manejar clic en logout
$(document).on('click', '.btn-logout', function(e) {
    e.preventDefault();
    
    $.ajax({
        url: 'logout.php',
        method: 'POST',
        dataType: 'json'
    })
    .done(function(response) {
        if(response.status === 'success') {
            // Recargar solo los elementos necesarios
            location.reload(); // O actualizar interfaz manualmente
        }
    })
    .fail(function() {
        mostrarNotificacion('Error al cerrar sesión', 'danger');
    });
});

// Actualizar al cargar la página
$(document).ready(actualizarContador);
</script>

