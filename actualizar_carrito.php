<?php
session_start();

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['cantidad'])) {
    $id = intval($_POST['id']);
    $cantidad = intval($_POST['cantidad']);
    
    if(isset($_SESSION['carrito'][$id])) {
        // Formato nuevo (array asociativo)
        if(is_array($_SESSION['carrito'][$id])) {
            $_SESSION['carrito'][$id]['cantidad'] = $cantidad;
        } 
        // Formato antiguo (solo cantidad)
        else {
            $_SESSION['carrito'][$id] = $cantidad;
        }
        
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