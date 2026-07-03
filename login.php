<?php
session_start();
require_once 'db.php';

// Recibimos los datos enviados vía AJAX (fetch) desde JavaScript
$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['usuario']) && isset($data['contrasena'])) {
    $email = mysqli_real_escape_string($conn, trim($data['usuario']));
    $password = trim($data['contrasena']);

    // Buscamos al usuario por correo y que esté activo
    $query = "SELECT id, nombre, rol, clave FROM usuarios WHERE email = '$email' AND estado = 'activo'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        // Verificamos la contraseña encriptada (bcrypt)
        if (password_verify($password, $row['clave'])) {
            // Creamos las variables de sesión
            $_SESSION['ID'] = $row['id'];
            $_SESSION['nombre'] = $row['nombre'];
            $_SESSION['rol'] = $row['rol'];
            
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Contraseña incorrecta.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Usuario no encontrado o inactivo.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Faltan credenciales.']);
}
?>