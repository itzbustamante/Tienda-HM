<?php
session_start();

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    
    if(isset($_SESSION['carrito'][$id])) {
        unset($_SESSION['carrito'][$id]);
        
        // Calcular total
        $total_carrito = 0;
        foreach($_SESSION['carrito'] as $item) {
            $total_carrito += is_array($item) ? $item['cantidad'] : $item;
        }
        
        echo json_encode(['status' => 'success', 'total_carrito' => $total_carrito]);
        exit;
    }
}

echo json_encode(['status' => 'error']);
?>