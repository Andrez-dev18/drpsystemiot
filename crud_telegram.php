<?php
session_start();
require 'config/conexion.php';

if (!isset($_SESSION['id'])) {
    die("Acceso denegado");
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action == 'add') {
    $nombre  = $_POST['nombre'];
    $chat_id = $_POST['chat_id'];

    $sql = "INSERT INTO config_telegram (nombre_contacto, chat_id) VALUES (?, ?)";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ss", $nombre, $chat_id);
    
    if($stmt->execute()){
        header("Location: panel_telegram.php");
        exit();
    } else {
        echo "Error al guardar: " . $conexion->error;
    }

} elseif ($action == 'edit') {
    $id_telegram = $_POST['id_telegram'];
    $nombre      = $_POST['nombre'];
    $chat_id     = $_POST['chat_id'];

    $sql = "UPDATE config_telegram SET nombre_contacto=?, chat_id=? WHERE id_telegram=?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ssi", $nombre, $chat_id, $id_telegram);

    if($stmt->execute()){
        header("Location: panel_telegram.php");
        exit();
    } else {
        echo "Error al actualizar: " . $conexion->error;
    }

} elseif ($action == 'toggle_status') {
    $id_telegram = $_GET['id'];
    $nuevo_estado = $_GET['status'];

    $sql = "UPDATE config_telegram SET notificar_alertas_criticas = ? WHERE id_telegram = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ii", $nuevo_estado, $id_telegram);
    
    if($stmt->execute()){
        header("Location: panel_telegram.php");
        exit();
    } else {
        echo "Error al cambiar estado: " . $conexion->error;
    }
} else {
    header("Location: panel_telegram.php");
    exit();
}
?>