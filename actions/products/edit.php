<?php
require_once '../../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $is_available = isset($_POST['is_available']) ? 1 : 0;

    $stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, category = ?, is_available = ? WHERE id = ?");
    $stmt->execute([$name, $price, $category, $is_available, $id]);

    header("Location: /lizas-bakeshop/admin/products.php");
    exit();
}
