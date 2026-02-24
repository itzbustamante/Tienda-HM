<?php
$dbhost = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "tienda_db";

$con = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);

if(!$con) {
    die("No se pudo conectar: " . mysqli_connect_error());
}

// Crear tabla de carritos si no existe
$query = "CREATE TABLE IF NOT EXISTS carritos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id VARCHAR(50) NOT NULL,
    carrito_data TEXT NOT NULL,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY (user_id)
)";
mysqli_query($con, $query);

mysqli_set_charset($con, "utf8");

// Verificar y crear tablas si no existen
$query = "SHOW TABLES LIKE 'favoritos'";
$result = mysqli_query($con, $query);

if(mysqli_num_rows($result) == 0) {
    $createTable = "CREATE TABLE `favoritos` (
        `id` INT NOT NULL AUTO_INCREMENT,
        `usuario_id` VARCHAR(50) NOT NULL,
        `producto_id` INT NOT NULL,
        `fecha_creacion` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        UNIQUE KEY `usuario_producto` (`usuario_id`, `producto_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    mysqli_query($con, $createTable);
}
?>