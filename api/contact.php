<?php
header('Content-Type: application/json; charset=UTF-8');

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method Not Allowed']);
    exit;
}

$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

if (!$data) {
    $data = $_POST;
}

// Log inquiry to local json file for backup/audit
$logFile = __DIR__ . '/inquiries.json';
$inquiries = [];

if (file_exists($logFile)) {
    $content = file_get_contents($logFile);
    $inquiries = json_decode($content, true) ?: [];
}

$newInquiry = [
    'timestamp' => date('Y-m-d H:i:s'),
    'name'      => isset($data['name']) ? htmlspecialchars($data['name']) : '',
    'email'     => isset($data['email']) ? htmlspecialchars($data['email']) : '',
    'phone'     => isset($data['phone']) ? htmlspecialchars($data['phone']) : '',
    'company'   => isset($data['company']) ? htmlspecialchars($data['company']) : '',
    'category'  => isset($data['category']) ? htmlspecialchars($data['category']) : '',
    'volume'    => isset($data['volume']) ? htmlspecialchars($data['volume']) : '',
    'message'   => isset($data['message']) ? htmlspecialchars($data['message']) : '',
    'ip'        => $_SERVER['REMOTE_ADDR'] ?? ''
];

$inquiries[] = $newInquiry;
@file_put_contents($logFile, json_encode($inquiries, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo json_encode(['success' => true, 'message' => 'Inquiry received successfully']);
exit;
