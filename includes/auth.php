<?php
// Simulan ang session kung hindi pa nasisimulan (para maiwasan ang "session already started" error)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kung walang naka-login na user, i-redirect sa login page
if (!isset($_SESSION['user_id'])) {
    header("Location: /lizas-bakeshop/index.php");
    exit();
}

// Function para i-check kung admin ang logged-in user
function isAdmin()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Function para i-check kung cashier ang logged-in user
function isCashier()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'cashier';
}
