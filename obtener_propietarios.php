<?php
session_start();
require_once 'db.php';
header('Content-Type: application/json');

// Solo el administrador puede listar a los propietarios
if (!isset($_SESSION['ID']) || strtolower($_SESSION['rol']) !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

$propietarios = [];
// Traemos a los usuarios activos que no sean el admin
$query = "SELECT id, nombre, email FROM usuarios WHERE rol != 'admin' AND estado = 'activo'";
$res = mysqli_query($conn, $query);

if ($res) {
    while ($row = mysqli_fetch_assoc($res)) {
        $propietarios[] = $row;
    }
    echo json_encode(['success' => true, 'data' => $propietarios]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error al cargar propietarios']);
}
?>