<?php
session_start();
require_once '../../includes/db.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'error' => 'No data received']);
    exit();
}

try {
    $conn->beginTransaction();
    
    $total = (float)$data['total'];
    
    $stmt = $conn->prepare("INSERT INTO orders (customer_name, contact_number, total_amount, order_type, status, processed_by) VALUES (?, ?, ?, 'pick-up', 'pending', ?)");
    $stmt->execute([$data['customer_name'], $data['contact_number'], $total, $_SESSION['user_id']]);
    $order_id = $conn->lastInsertId();
    
    foreach ($data['items'] as $item) {
        $subtotal = $item['price'] * $item['qty'];
        
        $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, subtotal) VALUES (?, ?, ?, ?)");
        $stmt->execute([$order_id, $item['id'], $item['qty'], $subtotal]);
        
        $stmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
        $stmt->execute([$item['qty'], $item['id']]);
    }
    
    $conn->commit();
    
    echo json_encode(['success' => true, 'order_id' => $order_id]);
    
} catch (Exception $e) {
    $conn->rollBack();
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>