<?php
session_start();
require_once 'db.php';

// Bloquear errores HTML para no romper la respuesta JSON de JavaScript
error_reporting(E_ALL);
ini_set('display_errors', 0);
header('Content-Type: application/json');

if (!isset($_SESSION['ID'])) { 
    echo json_encode([]); 
    exit; 
}

$rol = strtolower($_SESSION['rol'] ?? '');
$userId = intval($_SESSION['ID']);

// REGLA DE NEGOCIO: Diferenciación de visualización
if ($rol === 'admin' || $rol === 'administrador') {
    // El admin ve el catálogo completo
    $query = "SELECT * FROM propiedades ORDER BY id DESC";
    $stmt = mysqli_prepare($conn, $query);
} else {
    // El usuario común (Gestor/Propietario) ve SOLO sus inmuebles
    $query = "SELECT * FROM propiedades WHERE propietario_id = ? ORDER BY id DESC";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $userId);
}

if (!$stmt) {
    echo json_encode([]);
    exit;
}

mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$propiedades = [];

while ($row = mysqli_fetch_assoc($res)) {
    $imagenes = json_decode($row['imagenes'] ?? '[]', true) ?: [];
    $imagenPrincipal = !empty($imagenes) ? $imagenes[0] : ''; // La portada siempre es el índice 0

    // Método 100% nativo y seguro para recortar la descripción (evita que AWS falle)
    $desc = $row['descripcion'] ?? '';
    if (strlen($desc) > 50) {
        $desc = substr($desc, 0, 50) . "...";
    }

    $propiedades[] = [
        'id' => $row['id'],
        'tipo' => ucfirst($row['tipo_propiedad'] ?? ''),
        'descripcion' => $desc, 
        'dormitorios' => $row['dormitorios'] ?? 0,
        'banios' => $row['banios'] ?? 0,
        'area_construida' => $row['area_construida'] ?? 0,
        'precio_clp' => number_format((float)($row['precio_clp'] ?? 0), 0, ',', '.'),
        'ubicacion' => $row['ubicacion'] ?? '',
        'imagen' => $imagenPrincipal
    ];
}

echo json_encode($propiedades);
?>