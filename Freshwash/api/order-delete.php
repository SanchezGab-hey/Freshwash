<?php
// api/order-delete.php

require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(['error' => 'Method not allowed'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);

$order_id = $data['order_id'] ?? null;

if (!$order_id) {
    send_json(['error' => 'order_id required'], 400);
}

try {
    $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
    $stmt->execute([$order_id]);

    if ($stmt->rowCount() === 0) {
        send_json(['error' => 'Order not found'], 404);
    }

    send_json(['success' => true, 'message' => 'Order deleted']);

} catch (PDOException $e) {
    send_json(['error' => 'Failed to delete order', 'debug' => $e->getMessage()], 500);
}