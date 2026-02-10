<?php
// api/order-create.php

require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(['error' => 'Method not allowed'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);

$user_id        = $data['user_id']        ?? null;
$service_type   = trim($data['service_type']   ?? '');
$instructions   = trim($data['instructions']   ?? '');

if (!$user_id || empty($service_type)) {
    send_json(['error' => 'user_id and service_type are required'], 400);
}

$order_id = 'ORD-' . time() . '-' . mt_rand(100,999); // simple unique id

try {
    $stmt = $pdo->prepare("
        INSERT INTO orders (id, user_id, service_type, instructions)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([$order_id, $user_id, $service_type, $instructions]);

    send_json([
        'success' => true,
        'order_id' => $order_id,
        'message' => 'Order created successfully'
    ], 201);

} catch (PDOException $e) {
    send_json(['error' => 'Failed to create order', 'debug' => $e->getMessage()], 500);
}