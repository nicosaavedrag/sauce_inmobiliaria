<?php
session_start();
require_once 'db.php';
error_reporting(E_ALL); ini_set('display_errors', 0);

if (!isset($_SESSION['ID'])) { echo json_encode(['success'=>false, 'message'=>'No autorizado']); exit; }

if (empty($_POST)) { echo json_encode(['success'=>false, 'message'=>'Sin datos']); exit; }

$scriptDir  = rtrim(str_replace('\\','/', dirname($_SERVER['SCRIPT_FILENAME'])), '/');
$uploadDir  = $scriptDir . '/uploads/propiedades/';
$uploadWeb  = 'uploads/propiedades/'; 
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

$id              = trim($_POST['propiedad_id'] ?? '');
$propietario_id  = intval($_POST['propietario_id'] ?? 0);
if ($propietario_id <= 0) $propietario_id = $_SESSION['ID']; // Si no hay, asigna al logueado

$tipo            = $_POST['tipo_propiedad'];
$precio_clp      = floatval($_POST['precio_clp']);
$precio_uf       = floatval($_POST['precio_uf'] ?? 0);
$dormitorios     = intval($_POST['dormitorios']);
$banios          = intval($_POST['banios']);
$area_construida = floatval($_POST['area_construida']);
$area_total      = floatval($_POST['area_total']);
$fecha           = $_POST['fecha_publicacion'];
$solicitar       = $_POST['solicitar_visita'];
$descripcion     = trim($_POST['descripcion']);
$extras          = isset($_POST['extras']) ? implode(',', $_POST['extras']) : '';
$provincia       = trim($_POST['provincia'] ?? '');
$comuna          = trim($_POST['comuna'] ?? '');
$sector          = trim($_POST['sector'] ?? '');
$ubicacion       = implode(', ', array_filter([$provincia, $comuna, $sector]));

// NUEVO: Validación de Backend para Terrenos
if ($tipo !== 'terreno') {
    if ($dormitorios <= 0 || $banios <= 0 || $area_construida <= 0) {
        echo json_encode(['success'=>false, 'message'=>'Para Casas y Departamentos, los dormitorios, baños y área construida deben ser mayores a 0.']);
        exit;
    }
}

$bodega = intval($_POST['bodega'] ?? 0); $estacionamiento = intval($_POST['estacionamiento'] ?? 0);
$piscina = intval($_POST['piscina'] ?? 0); $cocina_amoblada = intval($_POST['cocina_amoblada'] ?? 0);
$antejardin = intval($_POST['antejardin'] ?? 0); $patio_trasero = intval($_POST['patio_trasero'] ?? 0); $logia = intval($_POST['logia'] ?? 0);

function subirImagenes($files, $dirFisico, $dirWeb) {
    $rutas = []; $allowed = ['image/jpeg','image/png','image/jpg','image/webp'];
    if (!isset($files['tmp_name']) || empty($files['tmp_name'][0])) return $rutas;
    foreach ($files['tmp_name'] as $i => $tmp) {
        if ($files['error'][$i] === UPLOAD_ERR_OK && in_array(mime_content_type($tmp), $allowed)) {
            $ext = strtolower(pathinfo($files['name'][$i], PATHINFO_EXTENSION));
            $nombre = uniqid('prop_', true) . '.' . $ext;
            if (move_uploaded_file($tmp, $dirFisico . $nombre)) $rutas[] = $dirWeb . $nombre;
        }
    }
    return $rutas;
}

$nuevasImagenes = [];
$idxPrincipal = isset($_POST['img_principal']) ? intval($_POST['img_principal']) : 0;
$borrarViejas = isset($_POST['borrar_fotos_viejas']) && $_POST['borrar_fotos_viejas'] == '1';

if (isset($_FILES['fotografias']) && !empty($_FILES['fotografias']['tmp_name'][0])) {
    $nuevasImagenes = subirImagenes($_FILES['fotografias'], $uploadDir, $uploadWeb);
    if ($idxPrincipal > 0 && $idxPrincipal < count($nuevasImagenes)) {
        $elegida = $nuevasImagenes[$idxPrincipal];
        unset($nuevasImagenes[$idxPrincipal]);
        array_unshift($nuevasImagenes, $elegida);
    }
}

if (empty($id)) {
    $imagenesJson = json_encode($nuevasImagenes);
    $sql = "INSERT INTO propiedades (
        propietario_id, tipo_propiedad, precio_clp, precio_uf, dormitorios, banios,
        area_construida, area_total, fecha_publicacion, solicitar_visita,
        descripcion, extras, ubicacion, provincia, comuna, sector, imagenes,
        bodega, estacionamiento, piscina, cocina_amoblada, antejardin, patio_trasero, logia
    ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
    $stmt = mysqli_prepare($conn, $sql);
    
    mysqli_stmt_bind_param($stmt, "isddiiddsssssssssiiiiiii",
        $propietario_id, $tipo, $precio_clp, $precio_uf, $dormitorios, $banios,
        $area_construida, $area_total, $fecha, $solicitar,
        $descripcion, $extras, $ubicacion, $provincia, $comuna, $sector, $imagenesJson,
        $bodega, $estacionamiento, $piscina, $cocina_amoblada, $antejardin, $patio_trasero, $logia
    );
} else {
    $stmtSel = mysqli_prepare($conn, "SELECT imagenes FROM propiedades WHERE id=?");
    mysqli_stmt_bind_param($stmtSel, "i", $id); mysqli_stmt_execute($stmtSel);
    $resSel = mysqli_stmt_get_result($stmtSel); $rowSel = mysqli_fetch_assoc($resSel);
    $imgAct = json_decode($rowSel['imagenes'] ?? '[]', true) ?: [];
    
    if ($borrarViejas) $imgAct = []; 

    if (!empty($nuevasImagenes)) {
        $imgFinal = array_slice(array_merge($nuevasImagenes, $imgAct), 0, 10);
    } else {
        if ($idxPrincipal > 0 && $idxPrincipal < count($imgAct)) {
            $elegida = $imgAct[$idxPrincipal]; unset($imgAct[$idxPrincipal]); array_unshift($imgAct, $elegida);
        }
        $imgFinal = array_slice($imgAct, 0, 10);
    }
    $imagenesJson = json_encode($imgFinal);

    $sql = "UPDATE propiedades SET
        propietario_id=?, tipo_propiedad=?, precio_clp=?, precio_uf=?, dormitorios=?, banios=?,
        area_construida=?, area_total=?, fecha_publicacion=?, solicitar_visita=?,
        descripcion=?, extras=?, ubicacion=?, provincia=?, comuna=?, sector=?, imagenes=?,
        bodega=?, estacionamiento=?, piscina=?, cocina_amoblada=?, antejardin=?, patio_trasero=?, logia=?
        WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);
    
    mysqli_stmt_bind_param($stmt, "isddiiddsssssssssiiiiiiii",
        $propietario_id, $tipo, $precio_clp, $precio_uf, $dormitorios, $banios,
        $area_construida, $area_total, $fecha, $solicitar,
        $descripcion, $extras, $ubicacion, $provincia, $comuna, $sector, $imagenesJson,
        $bodega, $estacionamiento, $piscina, $cocina_amoblada, $antejardin, $patio_trasero, $logia,
        $id
    );
}

if (mysqli_stmt_execute($stmt)) echo json_encode(['success'=>true,'message'=>'Propiedad guardada']);
else echo json_encode(['success'=>false,'message'=>'Error: '.mysqli_stmt_error($stmt)]);
?>