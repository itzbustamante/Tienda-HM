<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// SISTEMA DE NOTIFICACIONES
function mostrarNotificacion(mensaje, tipo = 'success') {
    const iconos = {
        'success': 'check_circle',
        'danger': 'error',
        'info': 'info',
        'warning': 'warning'
    };
    
    const notificacion = $(`
        <div class="alert alert-${tipo} alert-dismissible fade show m-3" role="alert">
            <div class="d-flex align-items-center">
                <span class="material-symbols-outlined me-2">
                    ${iconos[tipo] || 'notifications'}
                </span>
                <div>${mensaje}</div>
            </div>
        </div>
    `);
    
    $('#notificaciones').append(notificacion);
    
    setTimeout(() => {
        notificacion.alert('close');
    }, 3000);
}

// ========== MANEJADOR DE FAVORITOS ==========
$(document).on('click', '.btn-favorito', function(e) {
    e.preventDefault();
    const boton = $(this);
    const productoId = boton.data('id');
    const icono = boton.find('.material-symbols-outlined');
    const esFavorito = icono.hasClass('filled');
    
    $.ajax({
        url: 'manejar_favorito.php',
        method: 'POST',
        dataType: 'json',
        data: { 
            id: productoId,
            accion: esFavorito ? 'eliminar' : 'agregar'
        },
        success: function(response) {
            if(response.estado === 'exito') {
                icono.toggleClass('filled');
                mostrarNotificacion(response.mensaje, 'success');
                
                if(esFavorito && window.location.pathname.includes('favoritos.php')) {
                    boton.closest('.col-md-3').fadeOut(300, function() {
                        $(this).remove();
                        
                        if($('.col-md-3').length === 0) {
                            $('.row').html(`
                                <div class="col-12">
                                    <div class="alert alert-info">
                                        <p>No tienes productos favoritos aún.</p>
                                        <a href="index.php" class="btn btn-primary">Explorar productos</a>
                                    </div>
                                </div>
                            `);
                        }
                    });
                }
            } else {
                mostrarNotificacion(response.mensaje, 'danger');
            }
        },
        error: function(xhr, status, error) {
            console.error("Error:", error);
            mostrarNotificacion('Error de conexión', 'danger');
        }
    });
});

// ========== FUNCIONES DEL CARRITO ==========
function actualizarCarritoModal() {
    $.ajax({
        url: 'mostrar_carrito.php',
        method: 'GET',
        success: function(response) {
            $('#modal-body').html(response);
            actualizarContadorCarrito();
        },
        error: function() {
            mostrarNotificacion('Error al cargar el carrito', 'danger');
        }
    });
}

function actualizarContadorCarrito() {
    $.get('contador_carrito.php', function(total) {
        $('#carrito-count').text(total);
    });
}

// Agregar al carrito
$(document).on('click', '.btn-agregar-carrito:not(.disabled)', function() {
    const $btn = $(this);
    const idProducto = $btn.data('id');
    
    $btn.prop('disabled', true).html(`
        <span class="spinner-border spinner-border-sm" role="status"></span>
        Agregando...
    `);

    $.ajax({
        url: 'agregar_carrito.php',
        method: 'GET',
        data: { id: idProducto },
        dataType: 'json',
        success: function(response) {
            if(response.status === 'success') {
                mostrarNotificacion(response.message, 'success');
                actualizarContadorCarrito();
                actualizarCarritoModal();
            } else {
                mostrarNotificacion(response.message, 'danger');
            }
        },
        error: function() {
            mostrarNotificacion('Error de conexión', 'danger');
        },
        complete: function() {
            $btn.prop('disabled', false).text('Agregar al carrito');
        }
    });
});

// Sumar/Restar cantidad
$(document).on('click', '.btn-sumar, .btn-restar', function() {
    const boton = $(this);
    const input = boton.siblings('.cantidad-producto');
    const productoId = boton.data('id');
    let cantidad = parseInt(input.val());
    const stock = parseInt(input.data('stock'));
    
    if (boton.hasClass('btn-sumar')) {
        cantidad = cantidad < stock ? cantidad + 1 : stock;
    } else {
        cantidad = cantidad > 1 ? cantidad - 1 : 1;
    }
    
    input.val(cantidad);
    actualizarCantidadProducto(productoId, cantidad);
});

// Cambio manual de cantidad
$(document).on('change', '.cantidad-producto', function() {
    const input = $(this);
    const productoId = input.data('id');
    let cantidad = parseInt(input.val()) || 1;
    const stock = parseInt(input.data('stock'));
    
    cantidad = Math.max(1, Math.min(cantidad, stock));
    input.val(cantidad);
    
    actualizarCantidadProducto(productoId, cantidad);
});

function actualizarCantidadProducto(id, cantidad) {
    $.ajax({
        url: 'actualizar_carrito.php',
        method: 'POST',
        data: { id: id, cantidad: cantidad },
        dataType: 'json',
        success: function(response) {
            if(response.status === 'success') {
                actualizarCarritoModal();
            } else {
                mostrarNotificacion('Error al actualizar cantidad', 'danger');
            }
        }
    });
}

// Eliminar producto
$(document).on('click', '.btn-eliminar', function() {
    if(confirm('¿Eliminar este producto del carrito?')) {
        const productoId = $(this).data('id');
        
        $.ajax({
            url: 'eliminar_carrito.php',
            method: 'POST',
            data: { id: productoId },
            dataType: 'json',
            success: function(response) {
                if(response.status === 'success') {
                    mostrarNotificacion('Producto eliminado', 'success');
                    actualizarCarritoModal();
                }
            }
        });
    }
});

// Vaciar carrito
$(document).on('click', '#vaciar-carrito', function(e) {
    e.preventDefault();
    
    if(confirm('¿Estás seguro de vaciar todo el carrito?')) {
        $.ajax({
            url: 'vaciar_carrito.php',
            method: 'POST',
            dataType: 'json',
            success: function(response) {
                if(response.status === 'success') {
                    mostrarNotificacion('Carrito vaciado', 'success');
                    actualizarCarritoModal();
                }
            }
        });
    }
});

// ========== INICIALIZACIÓN ==========
$(document).ready(function() {
    // Cerrar menú mobile al hacer clic
    $(document).on('click', '.navbar-collapse.show a', function() {
        $('.navbar-collapse').collapse('hide');
    });
    
    // Actualizar carrito al abrir modal
    $('#carritoModal').on('show.bs.modal', function() {
        actualizarCarritoModal();
    });
    
    // Guardar carrito al salir (si está logueado)
    $(window).on('beforeunload', function() {
        <?php if(isset($_SESSION['user_id'])): ?>
            $.post('guardar_carrito.php');
        <?php endif; ?>
    });
});

// ========== LOGIN/LOGOUT ==========
$('#loginForm').on('submit', function(e) {
    e.preventDefault();
    const form = $(this);
    const submitBtn = form.find('button[type="submit"]');
    
    submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Procesando...');

    $.ajax({
        url: 'login.php',
        method: 'POST',
        data: form.serialize(),
        dataType: 'json',
        success: function(response) {
            if(response.status === 'success') {
                $('#loginModal').modal('hide');
                location.reload();
            } else {
                mostrarNotificacion(response.message, 'danger');
            }
        },
        error: function() {
            mostrarNotificacion('Error de conexión', 'danger');
        },
        complete: function() {
            submitBtn.prop('disabled', false).html('Iniciar Sesión');
        }
    });
});

$(document).on('click', '.btn-logout', function(e) {
    e.preventDefault();
    
    $.ajax({
        url: 'logout.php',
        method: 'POST',
        dataType: 'json',
        success: function(response) {
            if(response.status === 'success') {
                location.reload();
            }
        },
        error: function() {
            mostrarNotificacion('Error al cerrar sesión', 'danger');
        }
    });
});
</script>

</body>
</html>