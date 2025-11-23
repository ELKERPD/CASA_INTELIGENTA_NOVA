<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

date_default_timezone_set('America/Lima');

// =============================
// CONFIGURACIÓN
// =============================
$esp32_ip = "192.168.0.105";
$timeout = 3; // segundos

// =============================
// HELPERS
// =============================
function responder($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

function http_get_with_timeout($url, $timeout) {
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'timeout' => $timeout,
            'ignore_errors' => true
        ]
    ]);
    return @file_get_contents($url, false, $context);
}

// =============================
// MAIN LOGIC
// =============================
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    responder(["ok" => false, "error" => "JSON inválido o vacío"], 400);
}

// 1. Consultar Temperatura
if (isset($input['accion']) && $input['accion'] === 'get_temp') {
    $url = "http://$esp32_ip/temperatura";
    $response = http_get_with_timeout($url, $timeout);

    if ($response === false) {
        responder(["ok" => false, "error" => "Sin respuesta del ESP32", "temperatura" => "--"]);
    }

    // Extraer número (ej: "24.50")
    preg_match('/(-?\d+(\.\d+)?)/', $response, $matches);
    $temp = $matches[1] ?? "--";

    responder(["ok" => true, "temperatura" => $temp]);
}

// 2. Capturar Foto
if (isset($input['accion']) && $input['accion'] === 'get_foto') {
    $url = "http://$esp32_ip/camara";
    $imagen = http_get_with_timeout($url, $timeout);

    if ($imagen === false) {
        responder(["ok" => false, "error" => "No se pudo obtener la imagen"]);
    }

    $base64 = base64_encode($imagen);
    responder(["ok" => true, "imagen_base64" => $base64]);
}

// 3. Control de Dispositivos
if (isset($input['dispositivo']) && isset($input['estado'])) {
    $dispositivo = strtolower(trim($input['dispositivo']));
    $estado = strtolower(trim($input['estado']));

    $rutas = [
        "pasadizo"           => ["on" => "/pasadizo/on", "off" => "/pasadizo/off"],
        "sala"               => ["on" => "/sala/on", "off" => "/sala/off"],
        "cocina"             => ["on" => "/cocina/on", "off" => "/cocina/off"],
        "cocina inteligente" => ["on" => "/cocina_inteligente/on", "off" => "/cocina_inteligente/off"],
        "comedor"            => ["on" => "/comedor/on", "off" => "/comedor/off"],
        "tv"                 => ["on" => "/tv/on", "off" => "/tv/off"],
        "baño"               => ["on" => "/bano/on", "off" => "/bano/off"],
        "habitación"         => ["on" => "/habitacion/on", "off" => "/habitacion/off"],
        "cochera puerta"     => ["on" => "/cochera_puerta/on", "off" => "/cochera_puerta/off"],
        "cochera luz"        => ["on" => "/cochera_luz/on", "off" => "/cochera_luz/off"],
        "puerta"             => ["on" => "/puerta/on", "off" => "/puerta/off"],
    ];

    if (!isset($rutas[$dispositivo])) {
        responder(["ok" => false, "error" => "Dispositivo no encontrado: $dispositivo"], 400);
    }
    if (!isset($rutas[$dispositivo][$estado])) {
        responder(["ok" => false, "error" => "Estado inválido: $estado"], 400);
    }

    $url = "http://$esp32_ip" . $rutas[$dispositivo][$estado];
    $response = http_get_with_timeout($url, $timeout);

    if ($response === false) {
        responder(["ok" => false, "error" => "Sin comunicación con ESP32"]);
    }

    responder([
        "ok" => true,
        "dispositivo" => $dispositivo,
        "estado" => $estado,
        "mensaje" => "Comando enviado correctamente"
    ]);
}

responder(["ok" => false, "error" => "Acción no reconocida"], 400);
