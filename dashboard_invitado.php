<?php
session_start();

// Verificar si es INVITADO
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'INVITADO') {
    header("Location: login.php");
    exit;
}

$nombre = $_SESSION['nombre'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invitado - AVIS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo">
            <h1>AVIS <span style="font-size: 0.6em; color: #95a5a6;">INVITADO</span></h1>
        </div>
        <nav>
            <ul>
                <li>Hola, <strong><?php echo htmlspecialchars($nombre); ?></strong></li>
                <li><a href="logout.php" class="btn" style="background-color: var(--accent-color);">Cerrar Sesión</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <div class="dashboard-header" style="border-left: 5px solid #95a5a6;">
            <h2>Vista de Invitado</h2>
            <p>Tienes acceso limitado a la plataforma.</p>
        </div>

        <div class="dashboard-content">
            <div class="card">
                <h3>ℹ️ Información General</h3>
                <p>Conoce más sobre AVIS.</p>
                <button class="btn">Leer más</button>
            </div>
            <div class="card">
                <h3>📞 Contacto</h3>
                <p>¿Necesitas más acceso? Contáctanos.</p>
                <button class="btn">Soporte</button>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 AVIS System. Vista de Invitado.</p>
    </footer>
</body>
</html>
