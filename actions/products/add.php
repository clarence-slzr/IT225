<?php
require_once '../../includes/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $is_available = isset($_POST['is_available']) ? 1 : 0;

    $stmt = $conn->prepare("INSERT INTO products (name, price, category, is_available) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $price, $category, $is_available]);

    header("Location: /lizas-bakeshop/admin/products.php");
    exit();
}
