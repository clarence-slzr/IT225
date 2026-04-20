<?php
require_once '../../includes/db.php';

$id = $_GET['id'];

// First, delete related records in order_items
$stmt = $conn->prepare("DELETE FROM order_items WHERE product_id = ?");
$stmt->execute([$id]);

// Then delete the product
$stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
$stmt->execute([$id]);

header("Location: /lizas-bakeshop/admin/products.php");
exit();
?>