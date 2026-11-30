<?php
require('../config.php');
session_start();

// Ensure GET request
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method Not Allowed']);
    exit;
}

// Get data from AJAX
$username = trim($_GET['username'] ?? '');
$password = trim($_GET['password'] ?? '');
$redirect = $_GET['redirect'] ?? './';

// Required validation
if (!$username || !$password) {
    echo json_encode(['success' => false, 'message' => 'Username and password are required']);
    exit;
}

/* =========================
   API LOGIN REQUEST
========================= */
$payload = json_encode([
    'email'    => $username,   // your API expects email
    'password' => $password
]);

$ch = curl_init($API_URL.'/api/platform/login');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
    CURLOPT_POSTFIELDS     => $payload,
    CURLOPT_TIMEOUT        => 10
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$data = json_decode($response, true);

/* =========================
   HANDLE RESPONSE
========================= */
if ($httpCode === 200 && isset($data['token'])) {

    // ✅ Store session
    $_SESSION['user'] = [
        'email' => $username,
        'token' => $data['token'],
        'data'  => $data['user'] ?? []
    ];

    echo json_encode([
        'success' => true,
        'message' => 'Login successful',
        'redirect' => $redirect
    ]);
    exit;
} else {
    echo json_encode([
        'success' => false,
        'message' => $data['message'] ?? 'Invalid login',
        'redirect' => '/login.php'
    ]);
    exit;
}
