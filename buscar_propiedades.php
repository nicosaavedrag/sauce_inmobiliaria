<?php
// buscar_propiedades.php — búsqueda pública por ubicación y tipo
require_once 'db.php';
header('Content-Type: application/json');

$comuna    = trim($_GET['comuna']    ?? '');
$provincia = trim($_GET['provincia'] ?? '');
$sector    = trim($_GET['sector']    ?? '');
$tipo      = trim($_GET['tipo']      ?? ''); // ¡NUEVO FILTRO!

$condiciones = [];
$params      = [];
$tipos       = '';

if ($comuna !== '') {
    $condiciones[] = 'ubicacion LIKE ?';
    $params[]      = '%' . $comuna . '%';
    $tipos        .= 's';
}
if ($provincia !== '') {
    $condiciones[] = 'ubicacion LIKE ?';
    $params[]      = '%' . $provincia . '%';
    $tipos        .= 's';
}
if ($sector !== '') {
    $condiciones[] = 'ubicacion LIKE ?';
    $params[]      = '%' . $sector . '%';
    $tipos        .= 's';
}
// Aplicar filtro de tipo de propiedad si el usuario seleccionó uno
if ($tipo !== '') {
    $condiciones[] = 'tipo_propiedad = ?';
    $params[]      = $tipo;
    $tipos        .= 's';
}

$where = count($condiciones) ? 'WHERE ' . implode(' AND ', $condiciones) : '';
$sql   = "SELECT id, tipo_propiedad, descripcion, dormitorios, banios,
                 area_construida, area_total, precio_clp, precio_uf,
                 solicitar_visita, ubicacion, imagenes, fecha_publicacion
          FROM propiedades
          $where
          ORDER BY id DESC
          LIMIT 20";

$stmt = mysqli_prepare($conn, $sql);

if ($params) {
    mysqli_stmt_bind_param($stmt, $tipos, ...$params);
}

mysqli_stmt_execute($stmt);
$res  = mysqli_stmt_get_result($stmt);
$lista = [];

while ($row = mysqli_fetch_assoc($res)) {
    $imgs    = json_decode($row['imagenes'] ?? '[]', true);
    $primera = (!empty($imgs)) ? $imgs[0] : 'img/default.jpg';
    $lista[] = [
        'id'             => $row['id'],
        'tipo'           => $row['tipo_propiedad'],
        'descripcion'    => $row['descripcion'],
        'dormitorios'    => $row['dormitorios'],
        'banios'         => $row['banios'],
        'area_construida'=> $row['area_construida'],
        'area_total'     => $row['area_total'],
        'precio_clp'     => number_format($row['precio_clp'], 0, ',', '.'),
        'precio_uf'      => number_format($row['precio_uf'], 2, ',', '.'),
        'solicitar_visita'=> $row['solicitar_visita'],
        'ubicacion'      => $row['ubicacion'],
        'imagen'         => $primera,
        'imagenes'       => $imgs,
        'fecha'          => $row['fecha_publicacion']
    ];
}

echo json_encode($lista);
?>
