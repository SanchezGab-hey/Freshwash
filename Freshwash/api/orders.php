<?php
// api/orders.php

require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    send_json(['error' => 'Method not allowed'], 405);
}

// For simplicity — later you should use real authentication (session or token)
// Here we accept user_id from query string (very insecure for production!)
$user_id = $_GET['user_id'] ?? null;
$is_admin = isset($_GET['admin']) && $_GET['admin'] === 'true';  // fake admin flag — replace later

try {
    if ($is_admin) {
        // Admin sees all orders with customer info
        $stmt = $pdo->query("
            SELECT o.*, u.full_name, u.phone, u.address
            FROM orders o
            JOIN users u ON o.user_id = u.id
            ORDER BY o.created_at DESC
        ");
        $orders = $stmt->fetchAll();
    } else if ($user_id) {
        // Normal user sees only own orders
        $stmt = $pdo->prepare("
            SELECT * FROM orders 
            WHERE user_id = ? 
            ORDER BY created_at DESC
        ");
        $stmt->execute([$user_id]);
        $orders = $stmt->fetchAll();
    } else {
        send_json(['error' => 'user_id or admin flag required'], 400);
    }

    send_json(['success' => true, 'orders' => $orders]);

} catch (PDOException $e) {
    send_json(['error' => 'Failed to fetch orders', 'debug' => $e->getMessage()], 500);
}