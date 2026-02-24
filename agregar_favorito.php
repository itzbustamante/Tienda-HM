<?php
session_start();
include("connection.php");

if(!isset($_SESSION['user_id'])) {
    echo "Debes iniciar sesión para agregar favoritos";
    exit;
}

if(isset($_GET['id'])) {
    $producto_id = intval($_GET['id']);
    $usuario_id = $_SESSION['user_id'];
    
    // Verificar si ya está en favoritos
    $query = "SELECT * FROM favoritos WHERE usuario_id = '$usuario_id' AND producto_id = $producto_id";
    $result = mysqli_query($con, $query);
    
    if(mysqli_num_rows($result) > 0) {
        echo "Este producto ya está en tus favoritos";
    } else {
        // Agregar a favoritos
        $query = "INSERT INTO favoritos (usuario_id, producto_id) VALUES ('$usuario_id', $producto_id)";
        if(mysqli_query($con, $query)) {
            echo "Producto agregado a favoritos";
        } else {
            echo "Error al agregar a favoritos";
        }
    }
} else {
    echo "ID de producto no válido";
}
?>