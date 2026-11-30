<?php
// 30 minutes timeout
$timeout = 30 * 60;

// Set session cookie lifetime and server GC to 30 minutes
ini_set('session.gc_maxlifetime', (string)$timeout);
session_set_cookie_params([
    'lifetime' => $timeout,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);
session_start();
header('Content-Type: application/json');

$token = $_GET['token'] ?? '';
$email = $_GET['email'] ?? '';
$userData = json_decode($_GET['userData'] ?? '{}', true);

// Destroy session if last activity was more than $timeout seconds ago
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > $timeout)) {
    session_unset();
    session_destroy();
    // start a fresh session so we can store new data below
    session_start();
}

if(!$token || !$email){
    echo json_encode([
        'success' => false,
        'message' => 'Invalid data'
    ]);
    exit;
}

// Store in PHP session
$_SESSION['user'] = [
    'email' => $email,
    'token' => $token,
    'data'  => $userData
];
session_write_close();

echo json_encode([
    'success' => true,
    'message' => 'Session stored',
    'data' => $userData
]);
