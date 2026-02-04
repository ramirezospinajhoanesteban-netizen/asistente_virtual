<?php
session_start();
require_once 'conexion.php';

// Verificar si es USER
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'USER') {
    header("Location: login.php");
    exit;
}

$nombre = $_SESSION['nombre'];
$user_id = $_SESSION['user_id'];

// Obtener historial completo
$historial = [];
$stmt = $conn->prepare("SELECT id, pregunta, respuesta, fecha FROM consultas WHERE user_id = ? ORDER BY fecha DESC LIMIT 20");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result_hist = $stmt->get_result();
while ($row = $result_hist->fetch_assoc()) {
    $historial[] = $row;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chatbot Académico - AVIS</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Estilos específicos para interacción de historial */
        .history-item {
            transition: background 0.2s;
        }
        .history-item:hover {
            background-color: #e3e8ff;
            border-left: 3px solid var(--primary-color);
        }
        .history-date {
            font-size: 0.75rem;
            color: #999;
            display: block;
            margin-top: 4px;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <h1>AVIS <span style="font-size: 0.6em; color: #27ae60;">USER</span></h1>
        </div>
        <nav>
            <ul>
                <li>Hola, <strong><?php echo htmlspecialchars($nombre); ?></strong></li>
                <li><a href="logout.php" class="btn" style="background-color: var(--accent-color);">Cerrar Sesión</a></li>
            </ul>
        </nav>
    </header>

    <main class="container" style="max-width: 1400px;">
        <div class="dashboard-header" style="border-left: 5px solid #27ae60;">
            <h2>Asistente Académico</h2>
            <p>Realiza tus consultas educativas. <span style="font-size: 0.8em; color: #666;">(Powered by AI + AVIS Core)</span></p>
        </div>

        <div class="chat-wrapper">
            <!-- Sidebar Historial -->
            <div class="chat-history">
                <h3>Historial de Conversaciones</h3>
                <div id="history-list">
                    <?php if (empty($historial)): ?>
                        <p style="text-align: center; color: #999; margin-top: 20px;">Sin historial reciente.</p>
                    <?php
else: ?>
                        <?php foreach ($historial as $item): ?>
                            <!-- Al hacer click, cargamos esta conversación en el chat -->
                            <div class="history-item" onclick="loadConversation(<?php echo htmlspecialchars(json_encode($item)); ?>)">
                                <strong><?php echo htmlspecialchars(substr($item['pregunta'], 0, 25)) . (strlen($item['pregunta']) > 25 ? '...' : ''); ?></strong><br>
                                <span class="history-date"><?php echo $item['fecha']; ?></span>
                            </div>
                        <?php
    endforeach; ?>
                    <?php
endif; ?>
                </div>
            </div>

            <!-- Interfaz de Chat -->
            <div class="chat-interface">
                <div class="chat-messages" id="chat-messages">
                    <div class="message bot">
                        Hola <?php echo htmlspecialchars($nombre); ?>, soy tu asistente académico con IA. ¿Qué deseas aprender hoy?
                    </div>
                </div>
                <div class="chat-input-area">
                    <input type="text" id="user-input" placeholder="Pregunta sobre Ciencia, Historia o Programación..." autocomplete="off">
                    <button class="btn" onclick="sendMessage()">Enviar</button>
                    <button class="btn" onclick="clearChat()" style="background-color: #95a5a6; margin-left:5px;" title="Limpiar pantalla">🗑️</button>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 AVIS System. Módulo de Chat Inteligente.</p>
    </footer>

    <script>
        const chatMessages = document.getElementById('chat-messages');
        const userInput = document.getElementById('user-input');

        userInput.addEventListener('keypress', function (e) {
            if (e.key === 'Enter') sendMessage();
        });

        function clearChat() {
            chatMessages.innerHTML = '<div class="message bot">Chat limpiado. ¿En qué más puedo ayudarte?</div>';
        }

        // Cargar una conversación antigua en el chat visual
        function loadConversation(item) {
            chatMessages.innerHTML = '';
            // Mensaje de fecha
            const dateDiv = document.createElement('div');
            dateDiv.style.textAlign = 'center';
            dateDiv.style.fontSize = '0.8rem';
            dateDiv.style.color = '#999';
            dateDiv.style.marginBottom = '10px';
            dateDiv.textContent = '--- Archivo: ' + item.fecha + ' ---';
            chatMessages.appendChild(dateDiv);

            appendMessage(item.pregunta, 'user');
            appendMessage(item.respuesta, 'bot');
        }

        function appendMessage(text, sender) {
            const div = document.createElement('div');
            div.classList.add('message', sender);
            div.textContent = text;
            chatMessages.appendChild(div);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        async function sendMessage() {
            const text = userInput.value.trim();
            if (!text) return;

            appendMessage(text, 'user');
            userInput.value = '';

            // Indicador de "Escribiendo..."
            const loadingDiv = document.createElement('div');
            loadingDiv.classList.add('message', 'bot');
            loadingDiv.style.fontStyle = 'italic';
            loadingDiv.style.color = '#777';
            loadingDiv.id = 'loading-msg';
            loadingDiv.textContent = 'Pensando...';
            chatMessages.appendChild(loadingDiv);
            chatMessages.scrollTop = chatMessages.scrollHeight;

            try {
                const response = await fetch('procesar_chat.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ pregunta: text })
                });
                const data = await response.json();

                // Remover loading
                const loadingElement = document.getElementById('loading-msg');
                if(loadingElement) loadingElement.remove();

                if (data.success) {
                    appendMessage(data.respuesta, 'bot');
                    // Opcional: Recargar la página o actualizar sidebar para ver la nueva entrada en historial
                    // Para MVP, el usuario verá el update al refrescar o en próximo login 
                } else {
                    appendMessage(data.error || "Error desconocido", 'bot');
                }
            } catch (error) {
                const loadingElement = document.getElementById('loading-msg');
                if(loadingElement) loadingElement.remove();
                appendMessage("Error de conexión.", 'bot');
            }
        }
    </script>
</body>
</html>
