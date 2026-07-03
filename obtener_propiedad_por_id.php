<?php
session_start();
require_once 'db.php';
if (!isset($_SESSION['ID'])) exit(json_encode([]));
$id = $_GET['id'] ?? 0;
$query = "SELECT * FROM propiedades WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$prop = mysqli_fetch_assoc($res);
if ($prop) {
    $prop['extras'] = $prop['extras'] ?? '';
    $prop['imagenes'] = json_decode($prop['imagenes'], true) ?: [];
    header('Content-Type: application/json');
    echo json_encode($prop);
} else {
    echo json_encode([]);
}
?>