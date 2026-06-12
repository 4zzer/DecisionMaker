<?php
// includes/ai-api.php

function load_env() {
    $envPath = dirname(__DIR__) . '/.env';
    if (file_exists($envPath)) {
        $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line) || strpos($line, '#') === 0) {
                continue;
            }
            $parts = explode('=', $line, 2);
            if (count($parts) === 2) {
                $key = trim($parts[0]);
                $val = trim($parts[1]);
                $_ENV[$key] = $val;
                putenv("$key=$val");
            }
        }
    }
}

/**
 * Calls the Groq Chat Completion API
 * 
 * @param array $messages Array of messages in OpenAI format
 * @param bool $jsonMode Whether to enforce JSON output format
 * @return string The raw response content
 * @throws Exception
 */
function call_groq_api($messages, $jsonMode = false) {
    load_env();
    
    $apiKey = getenv('GROQ_API_KEY') ?: ($_ENV['GROQ_API_KEY'] ?? '');
    $model = getenv('GROQ_MODEL') ?: ($_ENV['GROQ_MODEL'] ?? 'llama-3.3-70b-versatile');
    
    if (empty($apiKey)) {
        throw new Exception("GROQ_API_KEY is not set in the .env file. Please check your configuration.");
    }
    
    $url = 'https://api.groq.com/openai/v1/chat/completions';
    
    $payload = [
        'model' => $model,
        'messages' => $messages,
        'temperature' => 0.2
    ];
    
    if ($jsonMode) {
        $payload['response_format'] = ['type' => 'json_object'];
    }
    
    $headers = [
        'Authorization: Bearer ' . $apiKey,
        'Content-Type: application/json'
    ];
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    if (curl_errno($ch)) {
        $error_msg = curl_error($ch);
        curl_close($ch);
        throw new Exception("CURL Error connecting to Groq API: " . $error_msg);
    }
    
    curl_close($ch);
    
    if ($httpCode !== 200) {
        $errDecoded = json_decode($response, true);
        $errMsg = $errDecoded['error']['message'] ?? 'Unknown Groq API error occurred.';
        throw new Exception("Groq API Error (HTTP $httpCode): " . $errMsg);
    }
    
    $result = json_decode($response, true);
    return $result['choices'][0]['message']['content'] ?? '';
}
