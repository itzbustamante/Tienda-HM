<?php
function agregarFavorito($con, $usuario_id, $producto_id) {
    $producto_id = intval($producto_id);
    $query = "INSERT INTO favoritos (usuario_id, producto_id) VALUES (?, ?)
              ON DUPLICATE KEY UPDATE fecha_creacion = CURRENT_TIMESTAMP";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, "si", $usuario_id, $producto_id);
    return mysqli_stmt_execute($stmt);
}

function eliminarFavorito($con, $usuario_id, $producto_id) {
    $producto_id = intval($producto_id);
    $query = "DELETE FROM favoritos WHERE usuario_id = ? AND producto_id = ?";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, "si", $usuario_id, $producto_id);
    return mysqli_stmt_execute($stmt);
}

function obtenerFavoritos($con, $usuario_id) {
    $query = "SELECT p.*, i.url_imagen 
              FROM favoritos f
              JOIN productos p ON f.producto_id = p.id
              JOIN imagenes_productos i ON p.id = i.producto_id
              WHERE f.usuario_id = ?
              GROUP BY p.id";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, "s", $usuario_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $favoritos = [];
    while($row = mysqli_fetch_assoc($result)) {
        $favoritos[] = $row;
    }
    return $favoritos;
}



?>