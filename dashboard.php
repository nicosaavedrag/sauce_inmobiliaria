<?php
session_start();

// Validación de sesión activa
if (!isset($_SESSION['ID'])) {
    header("Location: index.html?error=auth");
    exit();
}

// Rescatar el rol del usuario (por defecto lo tratamos en minúsculas para evitar errores)
$rolUsuario = strtolower($_SESSION['rol'] ?? '');
$esAdmin = ($rolUsuario === 'admin' || $rolUsuario === 'administrador');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Control - Sauce Inmobiliaria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body class="bg-dashboard">
    <header class="header-principal">
        <div class="logo">
            <h1>Sauce Inmobiliaria</h1>
        </div>
        <div class="user-info">
            <span> Bienvenido: <?php echo htmlspecialchars($_SESSION['nombre']); ?></span>
            <a href="logout.php" class="btn-salir">Cerrar Sesión</a>
        </div>
    </header>

    <main class="dashboard-main">
        <header class="dashboard-header">
            <h2>Panel de Gestión General</h2>
        </header>

        <nav class="grid-modulos" aria-label="Módulos administrativos">
            
            <?php if ($esAdmin): ?>
            <a href="crud-usuarios.html" class="modulo-card">
                <div class="icono">👥</div>
                <h3>Mantenedor de Usuarios</h3>
                <p>Gestionar Propietarios y Gestores Freelance.</p>
            </a>
            <?php endif; ?>

            <a href="crud-propiedades.php" class="modulo-card">
                <div class="icono">🏠</div>
                <h3>Mantenedor de Propiedades</h3>
                <p>Publicar, modificar o eliminar inmuebles del catálogo.</p>
            </a>
        </nav>
    </main>

    <footer>
        <p>© 2026 Sauce Inmobiliaria - Gestión Interna</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>