<?php
require_once '../../includes/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['username'];
    $full = $_POST['full_name'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $sql = "INSERT INTO users (username, full_name, password, role) VALUES (?, ?, ?, ?)";
    $query = $conn->prepare($sql);
    $query->execute([$user, $full, $pass, $role]);

    header("Location: /lizas-bakeshop/admin/users.php?success=1");
    exit();
}
