<?php
session_start(); // ¡Súper importante para que $_SESSION funcione!
require 'config/conexion.php';

$usuario = $_POST['user'];
$password = $_POST['pass'];

$query = "SELECT id_usuario, nombre, password, rol FROM usuarios WHERE usuario = ?";
$stmt = $conexion->prepare($query);
$stmt->bind_param("s", $usuario);
$stmt->execute();
$resultado = $stmt->get_result();

if ($user_data = $resultado->fetch_assoc()) {
    // Verificamos la contraseña encriptada
    if (password_verify($password, $user_data['password'])) {
        // Guardamos las variables de sesión
        $_SESSION['id'] = $user_data['id_usuario'];
        $_SESSION['nombre'] = $user_data['nombre'];
        $_SESSION['rol'] = $user_data['rol'];
        
        // --- LÓGICA DE RUTEO POR ROLES ---
        if ($user_data['rol'] === 'admin') {
            // El administrador va al panel de control total
            header("Location: panelControl.php");
            exit(); 
        } elseif ($user_data['rol'] === 'viewer') {
            // El usuario de solo lectura va al dashboard visual
            header("Location: dashboard.php");
            exit();
        } else {
            // Falla de seguridad o rol desconocido
            echo "<script>alert('Rol de usuario no autorizado'); window.location='login.php';</script>";
            exit();
        }
        
    } else {
        echo "<script>alert('Contraseña incorrecta'); window.location='login.php';</script>";
    }
} else {
    echo "<script>alert('Usuario no encontrado'); window.location='login.php';</script>";
}
?>