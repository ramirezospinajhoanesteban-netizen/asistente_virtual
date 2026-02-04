<?php
require_once 'conexion.php';

// Obtener historial ordenado por fecha descendente
$sql = "SELECT id, topic, created_at FROM study_sessions ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial - Asistente de Estudio IA</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <h1>📜 Historial de Estudio</h1>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="historial.php">Historial</a>
        </nav>
    </header>

    <div class="container">
        <div class="card">
            <h2>Sesiones Anteriores</h2>
            <?php if ($result->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Tema</th>
                            <th>Fecha</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($row['topic']); ?></strong></td>
                                <td class="date-col"><?php echo date("d/m/Y H:i", strtotime($row['created_at'])); ?></td>
                                <td>
                                    <a href="index.php?id=<?php echo $row['id']; ?>" style="text-decoration: none; color: var(--secondary-color);">
                                        Ver Detalles
                                    </a>
                                </td>
                            </tr>
                        <?php
                        endwhile; ?>
                    </tbody>
                </table>
            <?php
            else: ?>
                <p style="text-align: center; color: #666;">Aún no hay sesiones guardadas. ¡Empieza a estudiar hoy!</p>
                <div style="text-align: center; margin-top: 20px;">
                    <a href="index.php"><button>Comenzar Nueva Sesión</button></a>
                </div>
            <?php
            endif; ?>
        </div>
    </div>
</body>

</html>