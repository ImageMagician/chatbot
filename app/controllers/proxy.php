<?php
require __DIR__ . '/../../src/SystemMessages.php'; // DB of system messages including category, product, and specifications information

header("Access-Control-Allow-Origin: *"); // Allow requests (adjust in production)
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header('Content-Type: application/json');

// Check if the request is a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['error' => 'Only POST requests are accepted from this file.']);
    exit;
}

if ($_SERVER['HTTP_ORIGIN'] !== 'http://chat.uno') {
    http_response_code(403);
    echo json_encode(['error' => 'Request from unauthorized URL']);
    exit;
}

// Read the request body (optional validation)
$input = json_decode(file_get_contents('php://input'), true);

// DB Stuff
$systemMessage = new SystemMessage();
$api_key = $systemMessage->defineApiKey();

// System message builds
$generalMessages = $systemMessage->convertGeneralMessages();
$categories      = $systemMessage->convertCategories();
$productLinks    = $systemMessage->convertProductLinks();
$specs           = $systemMessage->convertProductSpecs();
//$documents       = $systemMessage->convertDocumentUploads();
$discontinued    = $systemMessage->convertDiscontinuedProducts();

if (!$input['messages'] || !is_array($input['messages'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request payload.']);
    exit;
}

function processChatGPT($messages) {
    global $api_key;

    // Call the external API
    $apiUrl = 'https://api.openai.com/v1/chat/completions';
    $apiKey = $api_key;

    // Add your API key to the request headers (or query params as required by the API)
    $headers = [
        "Authorization: Bearer $apiKey",
        "Content-Type: application/json"
    ];

    $payload = json_encode([
        "model" => "chatgpt-4o-latest",
        "temperature" => 0.5,
        "max_tokens" => 2048,
        "messages" => $messages
    ]);

    // Use cURL to send the request
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

    // Execute the request
    $response = curl_exec($ch);

    // Handle errors
    if ($response === false) {
        http_response_code(500);
        echo json_encode(['error' => 'cURL failed to fetch data']);
        exit;
    }

    // Close the cURL session
    curl_close($ch);

    return $response;
}

$messages = $input['messages'];

$systemMessage = [
    "role" => "system",
    "content" => implode("\n\n", array_map('strval', [
        $generalMessages .
        $productLinks .
        $categories .
        $specs .
        $discontinued
    ]))
];

// Check if system message is missing (e.g., if a conversation is continuing)
if ($messages[0]['role'] !== 'system') {
    array_unshift($messages, $systemMessage);
}

$response = processChatGPT($messages);

echo $response;
