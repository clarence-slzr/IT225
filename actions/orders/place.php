<?php
session_start();
require_once '../../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer = trim($_POST['customer_name']);
    $contact = trim($_POST['contact_number']);
    $order_type = $_POST['order_type'];
    $delivery_address = trim($_POST['delivery_address'] ?? '');
    $landmark = trim($_POST['landmark'] ?? '');
    $total = 0;
    $items = [];

    foreach ($_POST['products'] as $product) {
        if (isset($product['selected']) && $product['selected'] == 1 && isset($product['qty']) && $product['qty'] > 0) {
            $qty = (int)$product['qty'];

            $stmt = $conn->prepare("SELECT price FROM products WHERE id = ?");
            $stmt->execute([$product['id']]);
            $price = $stmt->fetchColumn();

            $subtotal = $price * $qty;
            $total += $subtotal;
            $items[] = ['id' => $product['id'], 'qty' => $qty, 'subtotal' => $subtotal];
        }
    }

    if (count($items) == 0) {
        $_SESSION['error'] = "Please select at least one product.";
        header("Location: /lizas-bakeshop/cashier/new-order.php");
        exit();
    }

    // STATUS IS 'pending' (hindi completed)
    $stmt = $conn->prepare("INSERT INTO orders (customer_name, contact_number, total_amount, order_type, delivery_address, landmark, status, processed_by) VALUES (?, ?, ?, ?, ?, ?, 'pending', ?)");
    $stmt->execute([$customer, $contact, $total, $order_type, $delivery_address, $landmark, $_SESSION['user_id']]);
    $order_id = $conn->lastInsertId();

    foreach ($items as $item) {
        $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, subtotal) VALUES (?, ?, ?, ?)");
        $stmt->execute([$order_id, $item['id'], $item['qty'], $item['subtotal']]);
    }

    if ($_SESSION['role'] == 'admin') {
        header("Location: /lizas-bakeshop/admin/orders.php");
    } else {
        header("Location: /lizas-bakeshop/cashier/orders.php");
    }
    exit();
}
