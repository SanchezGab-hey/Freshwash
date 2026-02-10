<?php
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(['error' => 'Method not allowed'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);

$username   = trim($data['username'] ?? '');
$password   = $data['password'] ?? '';
$user_type  = $data['user_type'] ?? '';

if (empty($username) || empty($password)) {
    send_json(['error' => 'Username and password required'], 400);
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND type = ?");
$stmt->execute([$username, $user_type]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    send_json(['error' => 'Invalid credentials'], 401);
}

// In real app use sessions or JWT — for simplicity we return user data
send_json([
    'success' => true,
    'user' => [
        'id'         => $user['id'],
        'username'   => $user['username'],
        'full_name'  => $user['full_name'],
        'type'       => $user['type']
    ]
]);