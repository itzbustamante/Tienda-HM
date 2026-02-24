<?php
function guardarCarrito($con, $user_id) {
    if (!isset($_SESSION['carrito'])) {
        return false;
    }
    
    $carrito_data = json_encode($_SESSION['carrito']);
    $carrito_data = mysqli_real_escape_string($con, $carrito_data);
    
    $query = "INSERT INTO carritos (user_id, carrito_data) 
              VALUES ('$user_id', '$carrito_data')
              ON DUPLICATE KEY UPDATE carrito_data = '$carrito_data'";
    
    return mysqli_query($con, $query);
}

function cargarCarrito($con, $user_id) {
    $query = "SELECT carrito_data FROM carritos WHERE user_id = '$user_id' LIMIT 1";
    $result = mysqli_query($con, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['carrito'] = json_decode($row['carrito_data'], true);
        return true;
    }
    
    $_SESSION['carrito'] = array();
    return false;
}
?>