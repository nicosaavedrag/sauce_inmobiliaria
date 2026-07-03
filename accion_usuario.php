<?php
session_start();
require_once 'db.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($_SESSION['ID']) || strtolower($_SESSION['rol']) !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Acceso denegado']);
    exit;
}

$id = intval($data['id']);
$tabla = preg_replace('/[^a-z]/', '', $data['tabla']); // Seguridad
$accion = $data['accion'];

if ($id <= 0 || !in_array($tabla, ['usuarios', 'gestores'])) {
    echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
    exit;
}

if ($accion === 'eliminar') {
    mysqli_query($conn, "DELETE FROM $tabla WHERE id = $id");
    echo json_encode(['success' => true, 'message' => 'Usuario eliminado permanentemente']);
    
} elseif ($accion === 'activar') {
    mysqli_query($conn, "UPDATE $tabla SET estado = 'activo' WHERE id = $id");
    
    // MAGIA: Sincronizar Gestor hacia la tabla Usuarios para que pueda loguearse
    if ($tabla === 'gestores') {
        $res = mysqli_query($conn, "SELECT nombre, email, clave FROM gestores WHERE id=$id");
        $g = mysqli_fetch_assoc($res);
        if ($g) {
            $email = $g['email'];
            $check = mysqli_query($conn, "SELECT id FROM usuarios WHERE email='$email'");
            if (mysqli_num_rows($check) == 0) {
                // Si no existe, lo inyecta como gestor activo
                $stmt = mysqli_prepare($conn, "INSERT INTO usuarios (nombre, email, clave, rol, estado) VALUES (?, ?, ?, 'gestor', 'activo')");
                mysqli_stmt_bind_param($stmt, "sss", $g['nombre'], $g['email'], $g['clave']);
                mysqli_stmt_execute($stmt);
            } else {
                mysqli_query($conn, "UPDATE usuarios SET estado='activo' WHERE email='$email'");
            }
        }
    }
    echo json_encode(['success' => true, 'message' => 'Usuario habilitado. Ya puede iniciar sesión.']);
    
} elseif ($accion === 'baja') {
    $nuevoEstado = ($tabla === 'gestores') ? 'rechazado' : 'inactivo';
    mysqli_query($conn, "UPDATE $tabla SET estado = '$nuevoEstado' WHERE id = $id");
    
    // Cortar acceso de login al gestor también
    if ($tabla === 'gestores') {
        $res = mysqli_query($conn, "SELECT email FROM gestores WHERE id=$id");
        $g = mysqli_fetch_assoc($res);
        if ($g) {
            $email = $g['email'];
            mysqli_query($conn, "UPDATE usuarios SET estado='inactivo' WHERE email='$email'");
        }
    }
    echo json_encode(['success' => true, 'message' => 'Usuario dado de baja exitosamente']);
}
?>