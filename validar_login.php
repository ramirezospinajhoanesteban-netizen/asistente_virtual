<?php
session_start();
require_once 'conexion.php';

// Habilitar reporte de errores para depuración (desactivar en producción)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Recibir datos crudos
    $usuario_input = isset($_POST['usuario']) ? trim($_POST['usuario']) : '';
    $contrasena_input = isset($_POST['contrasena']) ? trim($_POST['contrasena']) : '';

    if (empty($usuario_input) || empty($contrasena_input)) {
        $_SESSION['error'] = "Por favor, complete todos los campos.";
        header("Location: login.php");
        exit;
    }

    // 2. Consulta explícita y segura
    // Solicitud explícita de campos necesarios para validar
    $sql = "SELECT id, nombre, usuario, contrasena, rol, estado FROM users WHERE usuario = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Error en la preparación: " . $conn->error);
    }

    $stmt->bind_param("s", $usuario_input);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        // 3. Validación de integridad
        // Verificar estado activo antes de verificar contraseña
        if ((int)$row['estado'] !== 1) {
            $_SESSION['error'] = "Usuario inactivo. Contacte al administrador.";
            header("Location: login.php");
            exit;
        }

        // 4. Verificación de Contraseña (Core Debug)
        $hash_en_db = $row['contrasena'];

        if (password_verify($contrasena_input, $hash_en_db)) {
            // --- ÉXITO ---
            session_regenerate_id(true); // Prevenir Session Fixation
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['nombre'] = $row['nombre'];
            $_SESSION['usuario'] = $row['usuario'];
            $_SESSION['rol'] = $row['rol'];

            // Redirección según ROL
            switch ($_SESSION['rol']) {
                case 'ADMIN':
                    header("Location: dashboard_admin.php");
                    break;
                case 'INSTRUCTOR':
                    header("Location: dashboard_instructor.php");
                    break;
                case 'USER':
                    header("Location: dashboard_user.php");
                    break;
                case 'INVITADO':
                    header("Location: dashboard_invitado.php");
                    break;
                default:
                    // Fallback
                    header("Location: login.php");
                    break;
            }
            exit;
        }
        else {
            // --- ERROR DE CONTRASEÑA ---
            // Debugging interno (no mostrar esto al usuario final en prod, pero útil ahora)
            // error_log("Login fallido para: $usuario_input. InputLen: " . strlen($contrasena_input) . " HashLen: " . strlen($hash_en_db));

            $_SESSION['error'] = "Contraseña incorrecta.";
            header("Location: login.php");
            exit;
        }
    }
    else {
        $_SESSION['error'] = "Usuario no registrado.";
        header("Location: login.php");
        exit;
    }

    $stmt->close();
    $conn->close();
}
else {
    header("Location: login.php");
    exit;
}
?>
