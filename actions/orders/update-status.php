<?php
// Simulan ang session para magamit ang session variables (gaya ng role)
session_start();
// Isama ang database connection file
require_once '../../includes/db.php';

// Kunin ang order ID at bagong status mula sa URL parameters
$id = $_GET['id'];           // ID ng order na ie-update
$status = $_GET['status'];   // Bagong status (hal. pending, completed, cancelled)

// I-update ang status ng order sa database
// Gumamit ng prepared statement para iwasan ang SQL injection
$stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
$stmt->execute([$status, $id]); // Isama ang status at ID sa query

// I-redirect pabalik sa orders page depende sa role ng user
if ($_SESSION['role'] == 'admin') {
    // Kung admin, sa admin/orders.php ang balik na may success message
    header("Location: /lizas-bakeshop/admin/orders.php?success=1");
} else {
    // Kung cashier, sa cashier/orders.php ang balik na may success message
    header("Location: /lizas-bakeshop/cashier/orders.php?success=1");
}
exit(); 
?>