<?php
session_start();
require_once 'config/database.php';

header('Content-Type: application/json');

$database = new Database();
$db = $database->getConnection();

$message = trim($_POST['message'] ?? '');

if (!$message) {
    echo json_encode([
        'answer' => "Sorry, I didn't catch that.",
        'source' => 'error'
    ]);
    exit;
}

try {
    // Get Chatbase credentials from database
    $stmt = $db->prepare("
        SELECT field_name, field_value 
        FROM company_info 
        WHERE field_name IN ('chatbase_api_key', 'chatbase_chatbot_id')
    ");
    $stmt->execute();
    $config = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    
    $apiKey = $config['chatbase_api_key'] ?? '7af9b1e0-699b-4f6c-a8ee-c1dd2ff8bf8e';
    $chatbotId = $config['chatbase_chatbot_id'] ?? '2sYsvKESKnPFw1BVgz49H';
    
    if (!$apiKey || !$chatbotId) {
        throw new Exception('Chatbase credentials not configured');
    }
    
    // Call Chatbase API
    $response = callChatbaseAPI($message, $apiKey, $chatbotId);
    
    if ($response['success']) {
        echo json_encode([
            'answer' => $response['text'],
            'source' => 'chatbase'
        ]);
    } else {
        echo json_encode([
            'answer' => "I'm having trouble connecting right now. Please try again or contact us directly.",
            'source' => 'error'
        ]);
    }
    
} catch (Exception $e) {
    error_log("Chatbot Error: " . $e->getMessage());
    echo json_encode([
        'answer' => "Oops! Something went wrong. Please try again or contact us directly.",
        'source' => 'error'
    ]);
}

/**
 * Call Chatbase REST API
 * @param string $message User's message
 * @param string $apiKey Chatbase API key
 * @param string $chatbotId Chatbase Chatbot ID
 * @return array Response with 'success' and 'text' keys
 */
function callChatbaseAPI($message, $apiKey, $chatbotId) {
    $url = 'https://www.chatbase.co/api/v1/chat';
    
    $data = [
        'messages' => [
            [
                'content' => $message,
                'role' => 'user'
            ]
        ],
        'chatbotId' => $chatbotId,
        'stream' => false,
        'temperature' => 0
    ];
    
    // Initialize cURL
    $ch = curl_init($url);
    
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($data),
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . $apiKey,
            'Content-Type: application/json'
        ],
        CURLOPT_TIMEOUT => 30,
        CURLOPT_SSL_VERIFYPEER => true
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);
    
    // Handle response
    if ($httpCode === 200 && $response) {
        $result = json_decode($response, true);
        
        if (isset($result['text']) && !empty($result['text'])) {
            return [
                'success' => true,
                'text' => $result['text']
            ];
        }
    }
    
    error_log("Chatbase API Error: HTTP $httpCode - Response: $response - cURL Error: $curlError");
    
    return [
        'success' => false,
        'text' => '',
        'error' => "HTTP $httpCode"
    ];
}