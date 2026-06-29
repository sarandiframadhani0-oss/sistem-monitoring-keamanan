<?php
// =====================================================
// Sistem Deteksi Jarak dan Keamanan Ruangan
// API: ESP32 ambil perintah buzzer terbaru
// =====================================================

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/config.php';

// Validate API Key if configured
if (!empty(API_KEY)) {
    $headers = getallheaders();
    $apiKey = $headers['X-API-Key'] ?? $_GET['api_key'] ?? '';
    
    if ($apiKey !== API_KEY) {
        http_response_code(401);
        echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
        exit();
    }
}

try {
    $stmt = $conn->prepare("SELECT id, command_device FROM device_control WHERE status = 'pending' ORDER BY created_at ASC LIMIT 1");
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $id = $row['id'];
        
        // Update status jadi 'done' setelah diambil ESP32
        $updateStmt = $conn->prepare("UPDATE device_control SET status = 'done' WHERE id = ?");
        $updateStmt->bind_param("i", $id);
        $updateStmt->execute();
        $updateStmt->close();
        
        echo json_encode([
            'status'  => 'success',
            'command' => $row['command_device']
        ]);
    } else {
        echo json_encode([
            'status'  => 'success',
            'command' => 'none'
        ]);
    }
    
    $stmt->close();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error']);
}

$conn->close();
?>