<?php
session_start();
// Redirigir si ya hay sesión activa
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - AVIS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo">
            <h1>AVIS</h1>
        </div>
        <nav>
            <ul>
                <li><a href="index.php">Volver al Inicio</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="login-container">
            <h2>Iniciar Sesión</h2>
            
            <?php
if (isset($_SESSION['error'])) {
    echo '<div class="error-msg">' . $_SESSION['error'] . '</div>';
    unset($_SESSION['error']);
}
?>

            <form action="validar_login.php" method="POST">
                <div class="form-group">
                    <label for="usuario">Usuario</label>
                    <input type="text" id="usuario" name="usuario" placeholder="Ej: admin" required autofocus>
                </div>
                <div class="form-group">
                    <label for="contrasena">Contraseña</label>
                    <input type="password" id="contrasena" name="contrasena" placeholder="********" required>
                </div>
                <button type="submit" class="btn" style="width: 100%;">Entrar</button>
            </form>
            
            <div style="margin-top: 20px; text-align: left; font-size: 0.9em; color: #666; background: #f9f9f9; padding: 10px; border-radius: 5px;">
                <strong>Usuarios de prueba (Pass: 123456):</strong><br>
                - admin<br>
                - instructor<br>
                - user<br>
                - invitado
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 AVIS System. Todos los derechos reservados.</p>
    </footer>
</body>
</html>
