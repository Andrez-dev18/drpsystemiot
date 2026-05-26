<?php
$host = "192.168.1.7"; 
$user = "admin_drp";
$pass = "Drp_2026_seguro";
$db   = "drp_telemetria";

$conexion = new mysqli($host, $user, $pass, $db);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Iniciar sesión solo si no hay una activa previamente
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>