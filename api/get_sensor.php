<?php
// =====================================================
// Sistem Deteksi Jarak dan Keamanan Ruangan
// API: Kirim data sensor ke web dashboard
// =====================================================

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/config.php';

// Validate input
$limit  = isset($_GET['limit']) ? min(intval($_GET['limit']), 100) : 20;
$status = isset($_GET['status']) ? trim($_GET['status']) : '';

// Validate status parameter
$allowedStatus = ['aman', 'bahaya'];
if ($status !== '' && !in_array($status, $allowedStatus)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid status parameter']);
    exit();
}

try {
    if ($status !== '') {
        $stmt = $conn->prepare("SELECT id, distance, status, created_at FROM sensor_data WHERE status = ? ORDER BY created_at DESC LIMIT ?");
        $stmt->bind_param("si", $status, $limit);
    } else {
        $stmt = $conn->prepare("SELECT id, distance, status, created_at FROM sensor_data ORDER BY created_at DESC LIMIT ?");
        $stmt->bind_param("i", $limit);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    
    echo json_encode(['status' => 'success', 'data' => $data]);
    $stmt->close();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error']);
}

$conn->close();
?>