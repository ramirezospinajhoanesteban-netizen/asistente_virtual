<?php
session_start();

// Verificar si es INSTRUCTOR
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'INSTRUCTOR') {
    // Si es admin, permitir acceso o redirigir (normalmente admin puede ver todo, 
    // pero el requerimiento pide dashboards separados. Lo estricto es redirigir).
    // Para simplificar, estricto por ahora.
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
    <title>Panel de Instructor - AVIS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo">
            <h1>AVIS <span style="font-size: 0.6em; color: #f1c40f;">INSTRUCTOR</span></h1>
        </div>
        <nav>
            <ul>
                <li>Hola, <strong><?php echo htmlspecialchars($nombre); ?></strong></li>
                <li><a href="logout.php" class="btn" style="background-color: var(--accent-color);">Cerrar Sesión</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <div class="dashboard-header" style="border-left: 5px solid #f1c40f;">
            <h2>Panel de Instructor</h2>
            <p>Gestión de contenido y consultas.</p>
        </div>

        <div class="dashboard-content">
            <div class="card">
                <h3>❓ Gestión de Preguntas</h3>
                <p>Añadir nuevas respuestas al asistente.</p>
                <button class="btn">Gestionar</button>
            </div>
            <div class="card">
                <h3>📩 Consultas Pendientes</h3>
                <p>Revisar preguntas sin respuesta automática.</p>
                <button class="btn">Revisar</button>
            </div>
            <div class="card">
                <h3>📚 Mis Cursos</h3>
                <p>Material educativo asignado.</p>
                <button class="btn">Ver Material</button>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 AVIS System. Panel de Instructor.</p>
    </footer>
</body>
</html>
