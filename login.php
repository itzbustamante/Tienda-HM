<?php
session_start();
include("connection.php");
include("carrito_functions.php");

if($_SERVER['REQUEST_METHOD'] == "POST") {
    $user_name = mysqli_real_escape_string($con, $_POST['user_name']);
    $password = $_POST['password'];
    
    $query = "SELECT user_id FROM users WHERE user_name = '$user_name' LIMIT 1";
    $result = mysqli_query($con, $query);
    
    if($result && mysqli_num_rows($result) > 0) {
        $user_data = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $user_data['user_id'];
        
        // Cargar carrito guardado
        cargarCarrito($con, $user_data['user_id']);
        
        // Determinar si es una solicitud AJAX
        if(isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            // Respuesta para AJAX
            header('Content-Type: application/json');
            echo json_encode(['status' => 'success']);
            exit;
        } else {
            // Redirección normal para acceso directo
            header("Location: index.php");
            exit;
        }
    }
    
    // Manejo de errores
    $error_message = 'Credenciales incorrectas';
    
    if(isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => $error_message]);
        exit;
    } else {
        $_SESSION['error'] = $error_message;
    }
}

// Si no es POST o es acceso directo, mostrar el formulario
include 'header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-center">Iniciar Sesión</h3>
                </div>
                <div class="card-body">
                    <?php if(isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
                    <?php endif; ?>
                    <form id="loginForm" method="POST">
                        <div class="mb-3">
                            <label for="user_name" class="form-label">Usuario</label>
                            <input type="text" class="form-control" id="user_name" name="user_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Iniciar Sesión</button>
                    </form>
                    <div class="mt-3 text-center">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#signupModal">¿No tienes cuenta? Regístrate</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>