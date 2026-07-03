<?php
$host = 'localhost';
$user = 'root'; 
$pass = 'penka1234'; 
$dbname = 'sauce_inmobiliaria';

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Error de conexión a la base de datos: " . mysqli_connect_error());
}
?>

