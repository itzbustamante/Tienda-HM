<?php
session_start();
include("connection.php");

// Verificar si el carrito existe y tiene la estructura correcta
if(isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])) {
    echo '<div class="table-responsive">';
    echo '<table class="table">';
    echo '<thead><tr><th>Producto</th><th>Precio Unitario</th><th>Cantidad</th><th>Subtotal</th><th>Acciones</th></tr></thead>';
    echo '<tbody>';
    
    $total = 0;
    
    foreach($_SESSION['carrito'] as $id => $item) {

        if(is_array($item)) {

            $producto_id = $item['id'] ?? $id;
            $nombre = $item['nombre'] ?? 'Producto desconocido';
            $precio = $item['precio'] ?? 0;
            $cantidad = $item['cantidad'] ?? 1;
            $stock = $item['stock'] ?? 0;
        } else {

            $producto_id = $id;
            $cantidad = $item;
            
            // Obtener detalles del producto desde la base de datos
            $query = "SELECT nombre, precio, stock FROM productos WHERE id = ?";
            $stmt = mysqli_prepare($con, $query);
            mysqli_stmt_bind_param($stmt, "i", $producto_id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            
            if($producto = mysqli_fetch_assoc($result)) {
                $nombre = $producto['nombre'];
                $precio = $producto['precio'];
                $stock = $producto['stock'];
            } else {
                $nombre = 'Producto no encontrado';
                $precio = 0;
                $stock = 0;
            }
        }
        
        $subtotal = $precio * $cantidad;
        $total += $subtotal;
        
        echo '<tr>';
        echo '<td>'.htmlspecialchars($nombre).'</td>';
        echo '<td>$'.number_format($precio, 2).'</td>';
        echo '<td>';
        echo '<div class="input-group" style="max-width: 120px;">';
        echo '<button class="btn btn-outline-secondary btn-restar" data-id="'.$producto_id.'" type="button">-</button>';
        echo '<input type="text" class="form-control text-center cantidad-producto" value="'.$cantidad.'" data-id="'.$producto_id.'" data-stock="'.$stock.'">';
        echo '<button class="btn btn-outline-secondary btn-sumar" data-id="'.$producto_id.'" type="button">+</button>';
        echo '</div>';
        echo '</td>';
        echo '<td>$'.number_format($subtotal, 2).'</td>';
        echo '<td><button class="btn btn-danger btn-eliminar" data-id="'.$producto_id.'"><span class="material-symbols-outlined">delete</span></button></td>';
        echo '</tr>';
    }
    
    echo '<tr class="table-active">';
    echo '<td colspan="3" class="text-end"><strong>Total</strong></td>';
    echo '<td colspan="2"><strong>$'.number_format($total, 2).'</strong></td>';
    echo '</tr>';
    echo '</tbody>';
    echo '</table>';
    
    // Botones de acción
    echo '<div class="d-flex justify-content-between mt-3">';
    echo '<button class="btn btn-outline-danger" id="vaciar-carrito">Vaciar Carrito</button>';
    echo '<button class="btn btn-primary" id="proceder-pago">Proceder al Pago</button>';
    echo '</div>';
    
    echo '</div>';
} else {
    echo '<div class="alert alert-info text-center">¡Tu carrito está vacío!</div>';
}
?>