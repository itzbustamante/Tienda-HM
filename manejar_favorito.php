<?php
session_start();
include("connection.php");

// Configurar respuesta JSON
header('Content-Type: application/json');
$response = ['estado' => 'error', 'mensaje' => 'Error desconocido'];

// Verificar inicio de sesión
if(!isset($_SESSION['user_id'])) {
    $response = ['estado' => 'error', 'mensaje' => 'Debes iniciar sesión para agregar favoritos'];
    echo json_encode($response);
    exit;
}

// Verificar que se reciba un ID de producto
if(isset($_POST['id'])) {
    $producto_id = intval($_POST['id']);
    $usuario_id = $_SESSION['user_id'];
    $accion = $_POST['accion'] ?? '';
    
    if($accion === 'agregar') {
        // Verificar si ya está en favoritos
        $query = "SELECT * FROM favoritos WHERE usuario_id = ? AND producto_id = ?";
        $stmt = mysqli_prepare($con, $query);
        mysqli_stmt_bind_param($stmt, "ii", $usuario_id, $producto_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if(mysqli_num_rows($result) > 0) {
            // Producto ya está en favoritos
            $response = [
                'estado' => 'error', 
                'mensaje' => 'Este producto ya está en tus favoritos'
            ];
        } else {
            // Agregar a favoritos
            $insert_query = "INSERT INTO favoritos (usuario_id, producto_id) VALUES (?, ?)";
            $insert_stmt = mysqli_prepare($con, $insert_query);
            mysqli_stmt_bind_param($insert_stmt, "ii", $usuario_id, $producto_id);
            
            if(mysqli_stmt_execute($insert_stmt)) {
                $response = [
                    'estado' => 'exito', 
                    'mensaje' => 'Producto agregado a favoritos'
                ];
            } 
        }
    } elseif($accion === 'eliminar') {
        // Eliminar de favoritos
        $query = "DELETE FROM favoritos WHERE usuario_id = ? AND producto_id = ?";
        $stmt = mysqli_prepare($con, $query);
        mysqli_stmt_bind_param($stmt, "ii", $usuario_id, $producto_id);
        
        if(mysqli_stmt_execute($stmt)) {
            $response = [
                'estado' => 'exito', 
                'mensaje' => 'Producto eliminado de favoritos'
            ];
        } else {
            $response = [
                'estado' => 'error', 
                'mensaje' => 'Error al eliminar de favoritos'
            ];
        }
    }
} else {
    $response = [
        'estado' => 'error', 
        'mensaje' => 'ID de producto no válido'
    ];
}

// Devolver respuesta como JSON
echo json_encode($response);
?>