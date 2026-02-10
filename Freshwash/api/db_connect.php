<?php
// api/db_connect.php

header('Content-Type: application/json; charset=utf-8');

// === CHANGE THESE VALUES IF NEEDED ===
$host     = 'localhost';
$dbname   = 'freshwave_laundry';     // ← your database name
$username = 'root';                   // default XAMPP user
$password = '';                       // default XAMPP has no password

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'error'   => 'Database connection failed',
        'message' => $e->getMessage()   // ← remove this line in real production!
    ]);
    exit;
}

// Optional: helper function to send JSON responses
function send_json($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data);
    exit;
}