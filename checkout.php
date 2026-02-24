<?php
session_start();
include("connection.php");
include("functions.php");

$user_data = check_login($con);

if(empty($_SESSION['carrito'])) {
    header("Location: compras.php");
    exit;
}

include 'header.php';
?>

<div class="container mt-5">
    <h1 class="mb-4">Finalizar Compra</h1>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h4>Resumen del Pedido</h4>
                </div>
                <div class="card-body">
                    <?php include 'mostrar_carrito.php'; ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h4>Método de Pago</h4>
                </div>
                <div class="card-body">
                    <form id="form-pago">
                        <div class="mb-3">
                            <label class="form-label">Tarjeta de Crédito</label>
                            <input type="text" class="form-control" placeholder="Número de tarjeta" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Pagar Ahora</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$('#form-pago').submit(function(e) {
    e.preventDefault();
    
    $.ajax({
        url: 'procesar_pago.php',
        method: 'POST',
        data: $(this).serialize(),
        success: function(response) {
            if(response.success) {
                window.location.href = 'confirmacion.php';
            } else {
                mostrarNotificacion(response.message, 'danger');
            }
        }
    });
});
</script>

<?php include 'footer.php'; ?>