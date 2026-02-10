<?php
// api/register.php

require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(['error' => 'Method not allowed'], 405);
}

$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;

$username   = trim($data['username']   ?? '');
$password   = $data['password']   ?? '';
$full_name  = trim($data['full_name']  ?? '');
$phone      = trim($data['phone']      ?? '');
$address    = trim($data['address']    ?? '');
$type       = 'user';   // force normal users — admin must be created manually

if (empty($username) || empty($password) || empty($full_name) || empty($phone) || empty($address)) {
    send_json(['error' => 'All fields are required'], 400);
}

if (strlen($password) < 6) {
    send_json(['error' => 'Password must be at least 6 characters'], 400);
}

// Check if username already exists
$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$stmt->execute([$username]);
if ($stmt->fetch()) {
    send_json(['error' => 'Username already taken'], 409);
}

// Hash the password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare("
        INSERT INTO users (username, password, full_name, phone, address, type)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$username, $hashed_password, $full_name, $phone, $address, $type]);

    $user_id = $pdo->lastInsertId();

    send_json([
        'success' => true,
        'message' => 'Account created successfully',
        'user' => [
            'id'        => $user_id,
            'username'  => $username,
            'full_name' => $full_name,
            'type'      => $type
        ]
    ], 201);

} catch (PDOException $e) {
    if ($e->getCode() == 23000) { // duplicate entry
        send_json(['error' => 'Username already exists'], 409);
    }
    send_json(['error' => 'Registration failed', 'debug' => $e->getMessage()], 500);
}