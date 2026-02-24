<?php
session_start();
include("connection.php");
include("carrito_functions.php");

if(isset($_SESSION['user_id']) && isset($_SESSION['carrito'])) {
    guardarCarrito($con, $_SESSION['user_id']);
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'No hay usuario logueado']);
}
?>