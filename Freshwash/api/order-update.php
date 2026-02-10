<?php
// api/order-update.php

require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(['error' => 'Method not allowed'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);

$order_id   = $data['order_id']   ?? null;
$updates    = [];

if (isset($data['weight']))    $updates['weight']    = $data['weight'];
if (isset($data['price']))     $updates['price']     = $data['price'];
if (isset($data['status']))    $updates['status']    = $data['status'];
if (isset($data['notes']))     $updates['notes']     = $data['notes'];

if (!$order_id || empty($updates)) {
    send_json(['error' => 'order_id and at least one field to update required'], 400);
}

try {
    $set_clause = [];
    $params = [];
    foreach ($updates as $key => $value) {
        $set_clause[] = "$key = ?";
        $params[] = $value;
    }
    $params[] = $order_id;

    $sql = "UPDATE orders SET " . implode(', ', $set_clause) . " WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    if ($stmt->rowCount() === 0) {
        send_json(['error' => 'Order not found or no changes made'], 404);
    }

    send_json(['success' => true, 'message' => 'Order updated']);

} catch (PDOException $e) {
    send_json(['error' => 'Failed to update order', 'debug' => $e->getMessage()], 500);
}