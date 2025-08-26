<?php

namespace App\Controllers;

use PDO;

class ApiController extends Controller
{

    /*
     * The proxy function is what pulls all system prompts to help build the response to the user's question
     */
    public function proxy(): void
    {    // --- CORS HEADERS FIRST ---
        $stmt = $this->pdo()->prepare('SELECT url FROM `allowlist`');
        $stmt->execute();
        $allowListRaw = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // flatten into string array
        $allowList = array_map( fn( $row ) => $row[ 'url' ], $allowListRaw );

        $origin = $_SERVER['HTTP_ORIGIN'] ?? '';

        if ( in_array( $origin, $allowList, true ) ) {
            header('Access-Control-Allow-Origin: ' . $origin);
            header('Access-Control-Allow-Credentials: true'); // required if cookies/session are used
            header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
            header('Access-Control-Allow-Headers: Content-Type, X-Requested-With, Authorization');
            header('Vary: Origin');
            header('Content-Type: application/json');
        } else {
            // Optional: reject unknown origins
            http_response_code(403);
            echo json_encode([
                'error' => 'Unauthorized origin',
                'origin_received' => $origin,
                'allowList' => $allowList,
            ]);
            exit;
        }

        // --- HANDLE OPTIONS PRE-FLIGHT ---
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            // No body required
            http_response_code(200);
            exit;
        }

        $_SESSION['ip_address'] = $_SERVER['REMOTE_ADDR'];
        // Check if the request is a POST request
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405); // Method Not Allowed
            echo json_encode(['error' => 'Only POST requests are accepted from this file.']);
            exit;
        }

// Read the request body (optional validation)
        $input = json_decode(file_get_contents('php://input'), true);

// Load system messages
        $systemMessage = new MessagesController();
        $api_key = $systemMessage->defineApiKey();

// System message builds
        $generalMessages = $systemMessage->convertGeneralMessages();
        $categories      = $systemMessage->convertCategories();
        $productLinks    = $systemMessage->convertProductLinks();
        $specs           = $systemMessage->convertProductSpecs();
        $discontinued    = $systemMessage->convertDiscontinuedProducts();
        $documents       = $systemMessage->convertDocumentUploads();

        $messages = $input['messages'];

        $systemMessage = [
            "role" => "system",
            "content" => implode("\n\n", array_map('strval', [
                $generalMessages .
                $productLinks .
                $categories .
                $specs .
                $discontinued .
                $documents
            ]))
        ];

        // Check if system message is missing (e.g., if a conversation is continuing)
        if ($messages[0]['role'] !== 'system') {
            array_unshift($messages, $systemMessage);
        }

        // Call the external API
        $apiUrl = 'https://api.openai.com/v1/chat/completions';

        // Add the API key to the request headers (or query params as required by the API)
        $headers = [
            "Authorization: Bearer $api_key",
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

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        // Close the cURL session
        curl_close($ch);

        if ($httpCode >= 400) {
            http_response_code($httpCode);
            echo $response;
            exit;
        }

        // Proceed if successful response
        $responseData = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            http_response_code(500);
            echo json_encode(['error' => 'Invalid JSON response from API']);
            exit;
        }

        // Add the last assistant message to the $messages array for saving to db
        if (!empty( $responseData) ) {
            $messages[] = [
                "role" => "assistant",
                "content" => $responseData['choices'][0]['message']['content'] ?? ''
            ];

        }

        // Save thread to database
        $questionThread = new QuestionThreadsController();
        $questionThread->store($messages);

        echo $response;
    }

    public function api() : void {
        $this->proxy();
    }

    // used for widget.js to check product list against initial question
    public function remoteGetAllProducts () : void {
        // CORS Headers
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: GET, POST");
        header("Access-Control-Allow-Headers: Content-Type");

        // Handle options request
        if ( $_SERVER['REQUEST_METHOD'] === 'OPTIONS' ) {
            http_response_code(204);
            exit;
        }

        // Get all products
        $products = ProductsController::allProducts();

        // Return JSON
        header( 'Content-Type: application/json' );
        echo json_encode( $products );
    }
}
