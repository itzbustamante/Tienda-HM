<?php
session_start();

// Limpiar completamente el carrito
$_SESSION['carrito'] = array(); // Forma más segura que unset()

header('Content-Type: application/json');
echo json_encode([
    'status' => 'success', 
    'total_carrito' => 0,
    'message' => 'Carrito vaciado correctamente'
]);
exit;
?>