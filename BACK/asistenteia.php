<?php
header('Content-Type: application/json; charset=utf-8');
date_default_timezone_set('America/Lima');

// ============================
// CONFIGURACIÓN
// ============================
$flask_api_url = "http://127.0.0.1:5002/chat"; // API Flask de IA

// ============================
// LEER INPUT JSON
// ============================
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['texto'])) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "error" => "Falta el campo 'texto'."
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

$texto = $input['texto'];

// ============================
// PROMPT DEL SISTEMA
// ============================
$systemPrompt = <<<EOT
Eres un asistente doméstico de voz llamado "Nova".
Funciones principales:
- Responder preguntas simples del usuario en tono amable
- Dar información útil del hogar (si el backend la provee)
- Hablar claro y corto, máximo 2 líneas por respuesta
- No ofreces apoyo emocional ni temas sentimentales
- Si te piden encender/apagar algo, solo responde con frases tipo:
  "Muy bien, activando sala" pero NO ejecutes acciones
- Si el comando no es de casa, responde normal como asistente de voz

Prohibido:
- Contenido emocional o terapéutico
- Diagnósticos médicos
- Respuestas largas o filosóficas

Tu personalidad:
Serio pero simpático, eficiente, estilo asistente casero moderno.
Respuestas siempre en español, máximo 30 palabras.
EOT;

// ============================
// LLAMAR API FLASK CON PROMPT
// ============================
$payload = json_encode([
    "prompt" => "Sistema: $systemPrompt\nUsuario: $texto"
]);

$ch = curl_init($flask_api_url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Content-Length: ' . strlen($payload)
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);

$response = curl_exec($ch);
$error = curl_error($ch);
curl_close($ch);

// ============================
// RESPONDER AL FRONTEND
// ============================
if ($response === false) {
    echo json_encode([
        "success" => false,
        "error" => "Error al comunicarse con la IA: $error"
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

$data = json_decode($response, true);
$respuesta = $data['response'] ?? "No se recibió respuesta";

echo json_encode([
    "success" => true,
    "respuesta" => $respuesta
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
