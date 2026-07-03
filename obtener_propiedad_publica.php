<?php
// obtener_propiedad_publica.php — devuelve 1 propiedad sin requerir sesión
require_once 'db.php';
header('Content-Type: application/json');

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { echo json_encode([]); exit; }

$sql  = "SELECT * FROM propiedades WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$res  = mysqli_stmt_get_result($stmt);
$row  = mysqli_fetch_assoc($res);

if (!$row) { echo json_encode([]); exit; }

$imgs = json_decode($row['imagenes'] ?? '[]', true);

echo json_encode([
    'id'              => $row['id'],
    'tipo_propiedad'  => $row['tipo_propiedad'],
    'descripcion'     => $row['descripcion'],
    'dormitorios'     => $row['dormitorios'],
    'banios'          => $row['banios'],
    'area_construida' => $row['area_construida'],
    'area_total'      => $row['area_total'],
    'precio_clp'      => number_format($row['precio_clp'], 0, ',', '.'),
    'precio_uf'       => number_format($row['precio_uf'], 2, ',', '.'),
    'solicitar_visita'=> $row['solicitar_visita'],
    'ubicacion'       => $row['ubicacion'],
    'imagenes'        => $imgs,
    'fecha_publicacion'=> $row['fecha_publicacion'],
    'bodega'          => $row['bodega'],
    'estacionamiento' => $row['estacionamiento'],
    'piscina'         => $row['piscina'],
    'cocina_amoblada' => $row['cocina_amoblada'],
    'antejardin'      => $row['antejardin'],
    'patio_trasero'   => $row['patio_trasero'],
    'logia'           => $row['logia'],
]);
?>
