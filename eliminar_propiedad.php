<?php
session_start();
require_once 'db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['ID'])) { 
    echo json_encode(['success'=>false, 'message'=>'No autorizado']); 
    exit; 
}

$data = json_decode(file_get_contents("php://input"), true);
$id = intval($data['id'] ?? 0);
if ($id <= 0) { 
    echo json_encode(['success'=>false, 'message'=>'ID inválido']); 
    exit; 
}

$rol = strtolower($_SESSION['rol'] ?? '');
$userId = intval($_SESSION['ID']);

// REGLA DE NEGOCIO: Candado de eliminación
if ($rol === 'admin' || $rol === 'administrador') {
    // El admin puede eliminar cualquiera
    $sql = "DELETE FROM propiedades WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
} else {
    // El usuario común solo puede eliminarla SI coincide su propietario_id
    $sql = "DELETE FROM propiedades WHERE id = ? AND propietario_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $id, $userId);
}

if (mysqli_stmt_execute($stmt)) {
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        echo json_encode(['success'=>true, 'message'=>'Propiedad eliminada correctamente']);
    } else {
        echo json_encode(['success'=>false, 'message'=>'No se pudo eliminar. Es posible que esta propiedad no te pertenezca.']);
    }
} else {
    echo json_encode(['success'=>false, 'message'=>'Error de conexión a la Base de Datos.']);
}
?>