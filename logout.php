<?php
session_start();
require_once("connection.php");
require_once("carrito_functions.php");

// Configurar respuesta como JSON
header('Content-Type: application/json');

try {
    // Verificar si hay una sesión activa
    if (!isset($_SESSION['user_id'])) {
        throw new Exception('No hay sesión activa', 400);
    }

    $user_id = $_SESSION['user_id'];
    
    // Guardar el carrito antes de cerrar sesión
    if (function_exists('guardarCarrito')) {
        guardarCarrito($con, $user_id);
    }
    
    // Limpiar todos los datos de sesión
    $_SESSION = array();
    
    // Destruir la cookie de sesión
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(), 
            '', 
            time() - 42000,
            $params["path"], 
            $params["domain"],
            $params["secure"], 
            $params["httponly"]
        );
    }
    
    // Destruir la sesión
    session_destroy();

    echo json_encode([
        'status' => 'success',
        'message' => 'Sesión cerrada correctamente'
    ]);
    exit;

} catch (Exception $e) {
    http_response_code($e->getCode() ?: 500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
    exit;
}
?>