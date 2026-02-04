<?php
// procesar.php
require_once 'conexion.php';

// Función para simular la "IA"
function generateAIResponse($topic)
{
    // En una app real, aquí llamaríamos a la API de OpenAI/Gemini
    // Para este MVP, generamos contenido basado en plantillas

    $topic = trim($topic);
    $safe_topic = htmlspecialchars($topic);

    // 1. Generar Resumen
    $summary = "El tema **$safe_topic** es fundamental para comprender su área de estudio. " .
        "Se define por sus componentes principales y su impacto en sistemas más complejos. " .
        "Estudiar **$safe_topic** te permitirá desarrollar una base sólida para futuros aprendizajes. " .
        "Recuerda enfocarte en los conceptos clave y sus interacciones.";

    // 2. Generar Preguntas (Simuladas)
    $questions = [
        "1. ¿Cuál es el concepto central de $safe_topic?",
        "2. ¿Cómo afecta $safe_topic al contexto general de la disciplina?",
        "3. Menciona tres características principales de $safe_topic.",
        "4. ¿Cuál es la diferencia entre $safe_topic y sus conceptos opuestos?",
        "5. Explica un caso de uso práctico para $safe_topic."
    ];

    // 3. Generar Consejos (Pool ampliado para aleatoriedad)
    $all_tips = [
        "Utiliza mapas mentales para organizar las ideas sobre $safe_topic.",
        "Trata de explicar $safe_topic en tus propias palabras a otra persona.",
        "Busca ejemplos visuales o diagramas si $safe_topic es complejo.",
        "Divide el estudio de $safe_topic en sesiones cortas (Técnica Pomodoro).",
        "Revisa tus apuntes sobre $safe_topic 24 horas después de estudiarlo.",
        "Crea tarjetas de memoria (flashcards) para los términos clave.",
        "Relaciona $safe_topic con conocimientos que ya tienes.",
        "Practica con ejercicios o problemas resueltos.",
        "Grábate explicando el tema y escúchalo después.",
        "Estudia en un ambiente libre de distracciones.",
        "Haz un resumen de una página al finalizar la sesión.",
        "Intercala el estudio de $safe_topic con otros temas para mejorar la retención.",
        "Busca documentales o videos educativos confiables sobre el tema."
    ];

    // Seleccionar 5 consejos aleatorios únicos
    shuffle($all_tips);
    $tips = array_slice($all_tips, 0, 5);

    return [
        'summary' => $summary,
        'questions' => json_encode($questions, JSON_UNESCAPED_UNICODE),
        'tips' => json_encode($tips, JSON_UNESCAPED_UNICODE)
    ];
}

// Procesar Formulario
$result = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $error = "";

    // 1. Validar que el campo no esté vacío
    if (empty($_POST['topic'])) {
        $error = "El tema de estudio es obligatorio.";
    } else {
        $raw_topic = trim($_POST['topic']);

        // Blocklist de temas no académicos
        $forbidden_words = ['tiktok', 'instagram', 'influencer', 'viral', 'farándula', 'chisme', 'youtuber', 'streamer', 'gossip', 'facebook', 'twitter', 'videojuego', 'celebridad'];
        $is_forbidden = false;
        foreach ($forbidden_words as $word) {
            if (stripos($raw_topic, $word) !== false) {
                $is_forbidden = true;
                break;
            }
        }

        // 2. Validar longitud (5-100 caracteres)
        if (strlen($raw_topic) < 5) {
            $error = "El tema debe tener al menos 5 caracteres.";
        } elseif (strlen($raw_topic) > 100) {
            $error = "El tema no puede exceder los 100 caracteres.";
        }
        // 3. Control de dominio (Blocklist + Heurística)
        elseif ($is_forbidden) {
            $error = "El tema ingresado no parece ser académico. Por favor ingrese un tema de estudio válido.";
        } elseif (!preg_match('/[a-zA-ZáéíóúÁÉÍÓÚñÑ]/', $raw_topic)) {
            $error = "Por favor ingrese un tema de estudio válido (solo texto).";
        }
    }

    // Si hay error, redirigir con mensaje
    if (!empty($error)) {
        header("Location: index.php?error=" . urlencode($error));
        exit();
    }

    $topic = $conn->real_escape_string($raw_topic);

    // Generar contenido
    $ai_data = generateAIResponse($topic);

    $summary = $conn->real_escape_string($ai_data['summary']);
    $questions = $conn->real_escape_string($ai_data['questions']);
    $tips = $conn->real_escape_string($ai_data['tips']);

    // Guardar en Base de Datos
    $sql = "INSERT INTO study_sessions (topic, summary, questions, tips) VALUES ('$topic', '$summary', '$questions', '$tips')";

    if ($conn->query($sql) === TRUE) {
        $last_id = $conn->insert_id;
        // Redirigir para evitar reenvío de formulario al recargar, pasando el ID
        header("Location: index.php?id=" . $last_id);
        exit();
    } else {
        // En producción no mostraríamos el error SQL directamente al usuario
        header("Location: index.php?error=" . urlencode("Error al guardar la sesión. Inténtelo de nuevo."));
        exit();
    }
} else {
    // Si se accede directamente, volver al inicio
    if (basename($_SERVER['PHP_SELF']) == 'procesar.php') {
        header("Location: index.php");
        exit();
    }
}
