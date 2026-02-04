session_start();

// Verificar sesión
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Redirección inteligente si alguien intenta entrar a dashboard.php manualmente
switch ($_SESSION['rol']) {
    case 'ADMIN':
        header("Location: dashboard_admin.php");
        exit;
    case 'INSTRUCTOR':
        header("Location: dashboard_instructor.php");
        exit;
    case 'USER':
        header("Location: dashboard_user.php");
        exit;
    case 'INVITADO':
        header("Location: dashboard_invitado.php");
        exit;
    default:
        header("Location: login.php");
        exit;
}
?>
<!-- El resto del archivo es inalcanzable, pero lo dejamos vacio para evitar ejecucion -->
<?php exit; ?>

$nombre = $_SESSION['nombre'];
$rol = $_SESSION['rol'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Control - AVIS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo">
            <h1>AVIS <span style="font-size: 0.6em; color: #777;">Dashboard</span></h1>
        </div>
        <nav>
            <ul>
                <li>Hola, <strong><?php echo htmlspecialchars($nombre); ?></strong></li>
                <li><a href="logout.php" class="btn" style="background-color: var(--accent-color);">Cerrar Sesión</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <div class="dashboard-header">
            <h2>Bienvenido al Panel</h2>
            <p>Has iniciado sesión correctamente. Tu nivel de acceso es:</p>
            <span class="role-badge role-<?php echo strtolower($rol); ?>"><?php echo $rol; ?></span>
        </div>

        <div class="dashboard-content">
            <!-- Contenido Común -->
            <div class="card">
                <h3>Mi Perfil</h3>
                <p>Información básica de tu cuenta.</p>
                <p><strong>Usuario:</strong> <?php echo htmlspecialchars($nombre); ?></p>
                <p><strong>Estado:</strong> Activo</p>
            </div>

            <!-- Contenido Específico por Rol -->
            <?php if ($rol === 'ADMIN'): ?>
                <div class="card">
                    <h3>Administración</h3>
                    <p>Acceso total al sistema.</p>
                    <ul>
                        <li><a href="#">Gestionar Usuarios</a></li>
                        <li><a href="#">Configuración del Sistema</a></li>
                        <li><a href="#">Ver Registros (Logs)</a></li>
                    </ul>
                </div>
                <div class="card">
                    <h3>Reportes</h3>
                    <p>Estadísticas globales de la plataforma.</p>
                </div>
            <?php
endif; ?>

            <?php if ($rol === 'INSTRUCTOR' || $rol === 'ADMIN'): ?>
                <div class="card">
                    <h3>Gestión de Cursos</h3>
                    <p>Herramientas para crear y moderar contenido.</p>
                    <ul>
                        <li><a href="#">Mis Cursos</a></li>
                        <li><a href="#">Calificar Estudiantes</a></li>
                    </ul>
                </div>
            <?php
endif; ?>

            <?php if ($rol === 'USER' || $rol === 'ADMIN' || $rol === 'INSTRUCTOR'): ?>
                <div class="card">
                    <h3>Mis Cursos</h3>
                    <p>Accede a los cursos en los que estás inscrito.</p>
                    <button class="btn" style="margin-top: 10px;">Ir al Aula Virtual</button>
                </div>
            <?php
endif; ?>

            <?php if ($rol === 'INVITADO'): ?>
                <div class="card">
                    <h3>Acceso Limitado</h3>
                    <p>Como invitado, tienes acceso de solo lectura a ciertos recursos públicos.</p>
                    <p><a href="#">Ver catálogo público</a></p>
                </div>
                <div class="card">
                    <h3>Soporte</h3>
                    <p>Contacta al administrador para elevar tus privilegios.</p>
                </div>
            <?php
endif; ?>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 AVIS System. Panel de Control.</p>
    </footer>
</body>
</html>
