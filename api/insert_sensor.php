<?php
// =====================================================
// Sistem Deteksi Jarak dan Keamanan Ruangan
// API: Menerima data jarak dari ESP32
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

// Validate input
$distance = isset($_POST['distance']) ? floatval($_POST['distance']) : null;
$status   = isset($_POST['status']) ? trim($_POST['status']) : 'aman';

// Validate distance
if ($distance === null || $distance < 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid distance value']);
    exit();
}

// Auto-determine status based on distance
if ($distance <= 3) {
    $status = 'bahaya';
} else {
    $status = 'aman';
}

try {
    $stmt = $conn->prepare("INSERT INTO sensor_data (distance, status) VALUES (?, ?)");
    $stmt->bind_param("ds", $distance, $status);
    
    if ($stmt->execute()) {
        echo json_encode([
            'status'  => 'success',
            'message' => 'Data tersimpan',
            'distance' => $distance,
            'status_data' => $status
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Failed to save data']);
    }
    
    $stmt->close();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error']);
}

$conn->close();
?>