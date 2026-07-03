<?php
require_once 'db.php';

// Datos del usuario de prueba
$email = 'test@example.com';
$nombre = 'Usuario Prueba';
$password = 'Test123!';   
$rol = 'admin';

// Verificar si ya existe
$check = mysqli_query($conn, "SELECT id FROM usuarios WHERE email = '$email'");
if (mysqli_num_rows($check) > 0) {
    echo "El usuario $email ya existe.<br>";
    echo "<a href='index.html'>Ir al login</a>";
    exit;
}

// Hashear la contraseña con BCRYPT
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insertar (solo los campos que tienes en tu tabla)
$query = "INSERT INTO usuarios (nombre, email, clave, rol, estado) 
          VALUES (?, ?, ?, ?, 'activo')";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ssss", $nombre, $email, $hashed_password, $rol);

if (mysqli_stmt_execute($stmt)) {
    echo "<h3>✔ Usuario creado correctamente</h3>";
    echo "<p><strong>Email:</strong> $email</p>";
    echo "<p><strong>Contraseña:</strong> $password</p>";
    echo "<p><strong>Rol:</strong> $rol</p>";
    echo "<p><a href='index.html'>Ir al formulario de login</a></p>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>