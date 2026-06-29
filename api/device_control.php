<?php
// =====================================================
// Sistem Deteksi Jarak dan Keamanan Ruangan
// API: Terima perintah ON/OFF buzzer dari web dashboard
// =====================================================

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    exit();
}

// Validate API Key if configured
if (!empty(API_KEY)) {
    $headers = getallheaders();
    $apiKey = $headers['X-API-Key'] ?? $_POST['api_key'] ?? '';
    
    if ($apiKey !== API_KEY) {
        http_response_code(401);
        echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
        exit();
    }
}

// Validate command
$command = isset($_POST['command']) ? trim($_POST['command']) : '';
$allowedCommands = ['buzzer_on', 'buzzer_off'];

if (!in_array($command, $allowedCommands)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid command']);
    exit();
}

try {
    $stmt = $conn->prepare("INSERT INTO device_control (command_device, status) VALUES (?, 'pending')");
    $stmt->bind_param("s", $command);
    
    if ($stmt->execute()) {
        echo json_encode([
            'status'  => 'success',
            'message' => 'Perintah dikirim',
            'command' => $command
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Failed to send command']);
    }
    
    $stmt->close();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error']);
}

$conn->close();
?>