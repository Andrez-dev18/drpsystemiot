<?php
session_start();
require 'config/conexion.php';

if (!isset($_SESSION['id'])) {
    die("Acceso denegado");
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action == 'add') {
    $nombre   = $_POST['nombre'];
    $ip       = $_POST['ip'];
    $ssh_user = $_POST['ssh_user'];
    $ssh_pass = $_POST['ssh_pass'];
    $tipo     = $_POST['tipo'];
    $so       = $_POST['so'];
    $ruta     = $_POST['ruta'];

    // Ahora son 7 parámetros
    $sql = "INSERT INTO config_servidores (nombre_identificador, ip_address, ssh_usuario, ssh_clave, tipo_nodo, sistema_operativo, ruta_respaldo) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("sssssss", $nombre, $ip, $ssh_user, $ssh_pass, $tipo, $so, $ruta);

    if ($stmt->execute()) {
        header("Location: panelcontrol.php");
        exit();
    } else {
        echo "Error al guardar: " . $conexion->error;
    }
} elseif ($action == 'edit') {
    // Bloque NUEVO para actualizar datos
    $id_server = $_POST['id_server'];
    $nombre    = $_POST['nombre'];
    $ip        = $_POST['ip'];
    $ssh_user  = $_POST['ssh_user'];
    $tipo      = $_POST['tipo'];
    $so        = $_POST['so'];
    $ruta      = $_POST['ruta'];

    // Si el usuario escribió una nueva clave, la actualizamos. Si lo dejó en blanco, conservamos la que ya estaba.
    if (!empty($_POST['ssh_pass'])) {
        $ssh_pass = $_POST['ssh_pass'];
        $sql = "UPDATE config_servidores SET nombre_identificador=?, ip_address=?, ssh_usuario=?, ssh_clave=?, tipo_nodo=?, sistema_operativo=?, ruta_respaldo=? WHERE id_server=?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("sssssssi", $nombre, $ip, $ssh_user, $ssh_pass, $tipo, $so, $ruta, $id_server);
    } else {
        $sql = "UPDATE config_servidores SET nombre_identificador=?, ip_address=?, ssh_usuario=?, tipo_nodo=?, sistema_operativo=?, ruta_respaldo=? WHERE id_server=?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ssssssi", $nombre, $ip, $ssh_user, $tipo, $so, $ruta, $id_server);
    }

    if ($stmt->execute()) {
        header("Location: panelcontrol.php");
        exit();
    } else {
        echo "Error al actualizar: " . $conexion->error;
    }
} elseif ($action == 'toggle_status') {
    // Recibimos el ID y el nuevo estado (1 o 0)
    $id_server = $_GET['id'];
    $nuevo_estado = $_GET['status'];

    $sql = "UPDATE config_servidores SET estado_activo = ? WHERE id_server = ?";
    $stmt = $conexion->prepare($sql);
    
    // "ii" porque ambos son enteros
    $stmt->bind_param("ii", $nuevo_estado, $id_server);
    
    if($stmt->execute()){
        header("Location: panelcontrol.php");
        exit();
    } else {
        echo "Error al cambiar estado: " . $conexion->error;
    }
}
