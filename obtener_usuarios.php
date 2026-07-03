<?php
session_start();
require_once 'db.php';

// Ocultar errores de PHP para que no rompan el JSON si hay un fallo menor
error_reporting(E_ALL);
ini_set('display_errors', 0);
header('Content-Type: application/json');

// Validar seguridad: Solo el administrador puede ver esto
if (!isset($_SESSION['ID']) || strtolower($_SESSION['rol']) !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

$usuarios = [];

// 1. Traer SOLO Administradores (Tabla usuarios)
$queryAdmin = "SELECT id, 'N/A' as rut, nombre, email, rol as tipo, estado, 'usuarios' as tabla 
               FROM usuarios 
               WHERE rol = 'admin' OR rol = 'administrador'";
$resAdmin = mysqli_query($conn, $queryAdmin);

if($resAdmin) {
    while($row = mysqli_fetch_assoc($resAdmin)) {
        $usuarios[] = $row;
    }
}

// 2. Traer Gestores Freelance (Tabla gestores)
$queryGestor = "SELECT id, rut, nombre, email, 'gestor' as tipo, estado, 'gestores' as tabla FROM gestores";
$resGestor = mysqli_query($conn, $queryGestor);

if($resGestor) {
    while($row = mysqli_fetch_assoc($resGestor)) {
        $usuarios[] = $row;
    }
}

echo json_encode(['success' => true, 'data' => $usuarios]);
?>