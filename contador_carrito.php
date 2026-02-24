<?php
session_start();
$total = 0;
if(isset($_SESSION['carrito'])) {
    foreach($_SESSION['carrito'] as $item) {
        $total += is_array($item) ? $item['cantidad'] : $item;
    }
}
echo $total;
?>