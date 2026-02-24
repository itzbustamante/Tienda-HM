<?php
session_start();
include("connection.php");

header('Content-Type: application/json');

// Validar método HTTP
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    die(json_encode(['status' => 'error', 'message' => 'Método no permitido']));
}

// Validar parámetro ID
if (!isset($_GET['id'])) {
    http_response_code(400);
    die(json_encode(['status' => 'error', 'message' => 'ID de producto no proporcionado']));
}

$id_producto = intval($_GET['id']);

try {
    // Verificar conexión a BD
    if (!$con) {
        throw new Exception("Error de conexión a la base de datos", 500);
    }

    // Consultar producto con stock disponible
    $query = "SELECT id, nombre, precio, stock FROM productos WHERE id = ? AND stock > 0 LIMIT 1";
    $stmt = mysqli_prepare($con, $query);
    
    if (!$stmt) {
        throw new Exception("Error en la consulta SQL", 500);
    }
    
    mysqli_stmt_bind_param($stmt, "i", $id_producto);
    
    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Error al buscar el producto", 500);
    }
    
    $result = mysqli_stmt_get_result($stmt);
    $producto = mysqli_fetch_assoc($result);
    
    if (!$producto) {
        throw new Exception("Producto no disponible o agotado", 404);
    }

    // Inicializar carrito si no existe
    if (!isset($_SESSION['carrito'])) {
        $_SESSION['carrito'] = [];
    }

    if (isset($_SESSION['carrito'][$id_producto]) && !is_array($_SESSION['carrito'][$id_producto])) {
        $_SESSION['carrito'][$id_producto] = [
            'id' => $id_producto,
            'cantidad' => $_SESSION['carrito'][$id_producto],
            'precio' => $producto['precio'],
            'nombre' => $producto['nombre'],
            'stock' => $producto['stock']
        ];
    }

    // Obtener cantidad actual en carrito
    $cantidad_actual = $_SESSION['carrito'][$id_producto]['cantidad'] ?? 0;

    // Verificar disponibilidad (solo si el producto ya está en el carrito)
    if ($cantidad_actual >= $producto['stock']) {
        throw new Exception("Has alcanzado el límite de compra para este producto", 400);
    }

    // Actualizar carrito
    $_SESSION['carrito'][$id_producto] = [
        'id' => $id_producto,
        'nombre' => $producto['nombre'],
        'precio' => $producto['precio'],
        'cantidad' => $cantidad_actual + 1,
        'stock' => $producto['stock']
    ];

    // Calcular total del carrito
    $total_carrito = 0;
    foreach ($_SESSION['carrito'] as $item) {
        $total_carrito += is_array($item) ? $item['cantidad'] : $item;
    }

    // Respuesta exitosa
    echo json_encode([
        'status' => 'success',
        'message' => "{$producto['nombre']} agregado al carrito",
        'total_carrito' => $total_carrito,
        'stock_restante' => $producto['stock'] - ($cantidad_actual + 1),
        'producto' => [
            'id' => $producto['id'],
            'nombre' => $producto['nombre'],
            'precio' => $producto['precio']
        ]
    ]);

} catch (Exception $e) {
    http_response_code($e->getCode() ?: 500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage(),
        'error_code' => $e->getCode() ?: 'unknown_error'
    ]);
}

// Cerrar recursos
if (isset($stmt)) mysqli_stmt_close($stmt);
if (isset($con)) mysqli_close($con);
?>