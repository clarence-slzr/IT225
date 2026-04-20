<?php
require_once '../../includes/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $full_name = $_POST['full_name'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    // Check if username already exists
    $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $check->execute([$username]);
    if ($check->fetch()) {
        $_SESSION['error'] = "Username already exists!";
        header("Location: /lizas-bakeshop/admin/add-user.php");
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO users (username, full_name, password, role) VALUES (?, ?, ?, ?)");
    $stmt->execute([$username, $full_name, $password, $role]);

    header("Location: /lizas-bakeshop/admin/users.php?success=1");
    exit();
}
?>