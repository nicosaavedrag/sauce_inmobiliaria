<?php
session_start();
session_unset();
session_destroy();
// Redirigimos al index con un parámetro para que JS muestre la alerta
header("Location: index.html?logout=success");
exit();
?>