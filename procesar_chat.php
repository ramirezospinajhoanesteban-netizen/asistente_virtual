<?php
session_start();
require_once 'conexion.php';

// Configuración
header('Content-Type: application/json');
// PON TU API KEY DE HUGGING FACE AQUÍ
// Si no tienes una, el sistema usará automáticamente las respuestas locales.
define('HF_API_KEY', 'hf_XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX');

define('HF_API_URL', 'https://api-inference.huggingface.co/models/google/flan-t5-large');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['user_id'])) {
    http_response_code(403);
    echo json_encode(['error' => 'Acceso no autorizado']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$pregunta = isset($input['pregunta']) ? trim($input['pregunta']) : '';

if (empty($pregunta)) {
    echo json_encode(['error' => 'Por favor escribe una pregunta.']);
    exit;
}

// --- 1. FILTRO DE DOMINIO LOCAL (RAPIDO) ---
function esTemaProhibido($texto)
{
    $prohibidos = ['tiktok', 'instagram', 'influencer', 'famoso', 'chisme', 'viral', 'baile', 'farandula', 'youtuber', 'politica', 'futbol', 'messi', 'ronaldo'];
    $textoNorm = mb_strtolower($texto, 'UTF-8');
    foreach ($prohibidos as $p) {
        if (strpos($textoNorm, $p) !== false)
            return true;
    }
    return false;
}

if (esTemaProhibido($pregunta)) {
    echo json_encode([
        'success' => true,
        'respuesta' => "Lo siento, como asistente académico AVIS, no puedo responder preguntas sobre temas no educativos (farándula, deportes, viral, etc.). Por favor, céntrate en temas académicos.",
        'fecha' => date('Y-m-d H:i:s')
    ]);
    exit;
}

// --- 2. RESPUESTA LOCAL (FALLBACK) ---
function obtenerRespuestaLocal($pregunta)
{
    $p = mb_strtolower($pregunta, 'UTF-8');

    // Temas simples para fallback
    $respuestas = [
        'programacion' => [
            "En programación, una variable es un contenedor para almacenar datos.",
            "Un algoritmo es una secuencia de pasos lógicos para resolver un problema.",
            "Python es excelente para ciencia de datos e inteligencia artificial."
        ],
        'matematica' => [
            "El número Pi es la relación entre la longitud de una circunferencia y su diámetro (aprox 3.14159).",
            "La aritmética es la rama de la matemática que estudia los números y las operaciones elementales.",
            "Una ecuación diferencial relaciona una función con sus derivadas."
        ],
        'tecnologia' => [
            "La CPU es el cerebro de la computadora, encargado de procesar instrucciones.",
            "La memoria RAM almacena datos temporalmente para acceso rápido.",
            "El Blockchain es una base de datos distribuida y segura."
        ]
    ];

    if (strpos($p, 'program') !== false || strpos($p, 'codi') !== false)
        return $respuestas['programacion'][array_rand($respuestas['programacion'])];
    if (strpos($p, 'matem') !== false || strpos($p, 'calc') !== false)
        return $respuestas['matematica'][array_rand($respuestas['matematica'])];
    if (strpos($p, 'tecno') !== false || strpos($p, 'compu') !== false)
        return $respuestas['tecnologia'][array_rand($respuestas['tecnologia'])];

    return "Esa es una buena pregunta académica. Como estoy en modo sin conexión, te sugiero consultar tus libros de texto sobre el tema para una respuesta detallada.";
}

// --- 3. LLAMADA A API DE IA ---
function llamarIA($pregunta)
{
    // Si la key es la default, fallar rápido para usar local
    if (strpos(HF_API_KEY, 'hf_XXX') !== false)
        return false;

    // Prompt Engineering para forzar comportamiento académico
    $prompt = "Context: You are AVIS, a strict academic assistant. You only answer educational questions about Science, Math, History, or Programming. If the question is not academic, politely refuse. Question: $pregunta Answer:";

    $payload = json_encode(['inputs' => $prompt]);

    $ch = curl_init(HF_API_URL);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . HF_API_KEY
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5); // Timeout corto para no colgar

    $result = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 200) {
        $data = json_decode($result, true);
        if (isset($data[0]['generated_text'])) {
            return $data[0]['generated_text'];
        }
    }
    return false;
}

// --- LOGICA PRINCIPAL ---
$respuesta = llamarIA($pregunta);

if (!$respuesta) {
    // Si falla la IA, usar local
    $respuesta = obtenerRespuestaLocal($pregunta);
    $origen = "local";
}
else {
    $origen = "ia";
}

// Guardar en BD
try {
    $stmt = $conn->prepare("INSERT INTO consultas (user_id, pregunta, respuesta) VALUES (?, ?, ?)");
    $user_id = $_SESSION['user_id'];
    $stmt->bind_param("iss", $user_id, $pregunta, $respuesta);
    $stmt->execute();
    $stmt->close();

    echo json_encode([
        'success' => true,
        'respuesta' => $respuesta,
        'origen' => $origen,
        'fecha' => date('Y-m-d H:i:s')
    ]);
}
catch (Exception $e) {
    echo json_encode(['error' => 'Error interno al guardar.']);
}

$conn->close();
?>
