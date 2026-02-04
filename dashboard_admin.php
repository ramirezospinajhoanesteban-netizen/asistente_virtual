<?php
session_start();

// Verificar si el usuario está logueado y es ADMIN
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'ADMIN') {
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
    <title>Panel de Administración - AVIS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo">
            <h1>AVIS <span style="font-size: 0.6em; color: #e74c3c;">ADMIN</span></h1>
        </div>
        <nav>
            <ul>
                <li>Hola, <strong><?php echo htmlspecialchars($nombre); ?></strong></li>
                <li><a href="logout.php" class="btn" style="background-color: var(--accent-color);">Cerrar Sesión</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <div class="dashboard-header" style="border-left: 5px solid #e74c3c;">
            <h2>Panel Administrativo</h2>
            <p>Gestión total del sistema AVIS.</p>
        </div>

        <div class="dashboard-content">
            <div class="card">
                <h3>👥 Gestión de Usuarios</h3>
                <p>Crear, editar y eliminar usuarios.</p>
                <button class="btn">Administrar</button>
            </div>
            <div class="card">
                <h3>❓ Gestión de Preguntas</h3>
                <p>Configurar el chatbot y base de conocimiento.</p>
                <button class="btn">Configurar</button>
            </div>
            <div class="card">
                <h3>📊 Estadísticas</h3>
                <p>Ver métricas de uso del sistema.</p>
                <button class="btn">Ver Reportes</button>
            </div>
            <div class="card">
                <h3>⚙️ Configuración</h3>
                <p>Ajustes generales de la plataforma.</p>
                <button class="btn">Ajustes</button>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 AVIS System. Panel de Administración.</p>
    </footer>
</body>
</html>
