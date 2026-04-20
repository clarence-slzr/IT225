<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
require_once 'includes/header.php';

if (isAdmin()) {
    header("Location: /lizas-bakeshop/admin/orders.php");
    exit();
} elseif (isCashier()) {
    header("Location: /lizas-bakeshop/cashier/orders.php");
    exit();
} else {
    header("Location: /lizas-bakeshop/dashboard.php");
    exit();
}
?>