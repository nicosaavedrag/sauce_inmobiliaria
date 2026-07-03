<?php
session_start();
require_once 'db.php';

// 1. Apagar visualización de errores HTML que rompen la alerta visual
error_reporting(0);
ini_set('display_errors', 0);
header('Content-Type: application/json');

// 2. Capturador de errores fatales (Para evitar el mensaje de "Sin conexión")
register_shutdown_function(function() {
    $error = error_get_last();
    if ($error !== null && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        echo json_encode(['success' => false, 'message' => 'Error fatal del servidor: ' . $error['message']]);
        exit;
    }
});

if (empty($_POST)) {
    echo json_encode(['success' => false, 'message' => 'No se recibieron datos.']);
    exit;
}

$rut       = trim($_POST['rut']       ?? '');
$nombre    = trim($_POST['nombre']    ?? '');
$fecha_nac = trim($_POST['fecha_nac'] ?? '');
$email     = trim($_POST['email']     ?? '');
$password  = trim($_POST['password']  ?? '');
$telefono  = trim($_POST['telefono']  ?? '');
$sexo      = substr(trim($_POST['sexo'] ?? ''), 0, 1);

$faltantes = [];
foreach (['rut','nombre','fecha_nac','email','password','sexo','telefono'] as $campo) {
    if (empty($$campo)) $faltantes[] = $campo;
}
if (!empty($faltantes)) {
    echo json_encode(['success' => false, 'message' => 'Faltan campos obligatorios.']);
    exit;
}

// 3. MANEJO INTELIGENTE DEL ARCHIVO
if (!isset($_FILES['certificado'])) {
    echo json_encode(['success' => false, 'message' => 'Debe adjuntar un PDF.']);
    exit;
}

if ($_FILES['certificado']['error'] !== UPLOAD_ERR_OK) {
    if ($_FILES['certificado']['error'] == UPLOAD_ERR_INI_SIZE || $_FILES['certificado']['error'] == UPLOAD_ERR_FORM_SIZE) {
        echo json_encode(['success' => false, 'message' => 'El PDF es demasiado pesado. El límite del servidor es 2MB.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al subir archivo. (Código: ' . $_FILES['certificado']['error'] . ')']);
    }
    exit;
}

$archivoTmp  = $_FILES['certificado']['tmp_name'];
$archivoNom  = $_FILES['certificado']['name'];
$ext         = strtolower(pathinfo($archivoNom, PATHINFO_EXTENSION));

// 4. EVITAR CRASHEO POR FALTA DE MÓDULOS EN AWS
$mime = '';
if (function_exists('mime_content_type')) {
    $mime = @mime_content_type($archivoTmp);
} else {
    $mime = $_FILES['certificado']['type'];
}

if ($ext !== 'pdf' || strpos($mime, 'pdf') === false) {
    echo json_encode(['success' => false, 'message' => 'El archivo debe ser un PDF válido.']);
    exit;
}

// 5. CREACIÓN SEGURA DE CARPETA (Manejando errores de AWS)
$scriptDir = rtrim(str_replace('\\','/', dirname($_SERVER['SCRIPT_FILENAME'])), '/');
$dirFisico = $scriptDir . '/uploads/certificados/'; 
$dirWeb    = 'uploads/certificados/';               

if (!is_dir($dirFisico)) {
    if (!@mkdir($dirFisico, 0775, true)) {
        echo json_encode(['success' => false, 'message' => 'Error de servidor: AWS denegó los permisos para crear la carpeta.']);
        exit;
    }
}

$nombrePDF   = uniqid('cert_') . '.pdf';
$rutaFisica  = $dirFisico . $nombrePDF;
$rutaWeb     = $dirWeb . $nombrePDF;

if (!@move_uploaded_file($archivoTmp, $rutaFisica)) {
    echo json_encode(['success' => false, 'message' => 'Error: AWS denegó guardar el PDF. Asegúrate de haber ejecutado los comandos chown.']);
    exit;
}

$claveHash = password_hash($password, PASSWORD_DEFAULT);

$sql  = "INSERT INTO gestores (rut, nombre, fecha_nac, email, clave, sexo, telefono, certificado_pdf, estado)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pendiente')";
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Error BD: ' . mysqli_error($conn)]);
    exit;
}

mysqli_stmt_bind_param($stmt, 'ssssssss',
    $rut, $nombre, $fecha_nac, $email,
    $claveHash, $sexo, $telefono, $rutaWeb
);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['success' => true, 'message' => 'Postulación enviada correctamente.']);
} else {
    $err = mysqli_stmt_error($stmt);
    if (strpos($err, 'Duplicate') !== false) {
        echo json_encode(['success' => false, 'message' => 'RUT o correo ya registrados.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error SQL: ' . $err]);
    }
}
?>
