<?php
session_start();
include("connection.php");

header('Content-Type: application/json');

try {
    $query = "SELECT p.id, p.nombre, p.stock FROM productos p";
    $result = mysqli_query($con, $query);
    
    $productos = [];
    while($row = mysqli_fetch_assoc($result)) {
        $en_carrito = $_SESSION['carrito'][$row['id']]['cantidad'] ?? 0;
        $productos[] = [
            'id' => $row['id'],
            'nombre' => $row['nombre'],
            'stock' => $row['stock'],
            'en_carrito' => $en_carrito,
            'disponible' => $row['stock'] - $en_carrito
        ];
    }
    
    echo json_encode($productos);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>