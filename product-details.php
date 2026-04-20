<?php
session_start();
require_once 'includes/db.php';

// Kunin ang product ID mula sa URL
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Kunin ang product details mula sa database
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    header("Location: /lizas-bakeshop/");
    exit();
}

// Determine stock status
if ($product['stock'] <= 0) {
    $stock_class = 'stock-out';
    $stock_text = 'Out of Stock';
} elseif ($product['stock'] < 10) {
    $stock_class = 'stock-low';
    $stock_text = 'Low Stock';
} else {
    $stock_class = 'stock-in';
    $stock_text = 'In Stock';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['name']) ?> | Liza's Bakeshop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
            background: #f8fafc;
            color: #1e293b;
            line-height: 1.5;
        }

        /* Navigation */
        .navbar {
            background: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            border-bottom: 1px solid #e2e8f0;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-img {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
        }

        .logo h1 {
            font-size: 1.2rem;
            font-weight: 700;
            color: #1e293b;
        }

        .logo h1 span {
            color: #d4a373;
        }

        .nav-links {
            display: flex;
            gap: 25px;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav-links a {
            text-decoration: none;
            color: #475569;
            transition: color 0.3s ease;
            font-weight: 500;
        }

        .nav-links a:hover {
            color: #d4a373;
        }

        .btn-login-nav {
            background: #d4a373;
            color: white;
            padding: 6px 20px;
            border-radius: 30px;
        }

        .btn-login-nav:hover {
            background: #b88b5a;
            color: white;
        }

        /* Product Detail - Simplified */
        .product-container {
            max-width: 800px;
            margin: 40px auto;
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
            border: 1px solid #e2e8f0;
        }

        .product-header {
            background: #f8fafc;
            padding: 20px;
            border-bottom: 1px solid #e2e8f0;
        }

        .product-header h1 {
            font-size: 1.3rem;
            color: #1e293b;
        }

        .product-body {
            padding: 25px;
        }

        .product-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: #d4a373;
            margin-bottom: 10px;
        }

        .product-stock {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 500;
            margin-bottom: 20px;
        }

        .stock-in {
            background: #ecfdf5;
            color: #10b981;
        }

        .stock-low {
            background: #fffbeb;
            color: #f59e0b;
        }

        .stock-out {
            background: #fef2f2;
            color: #ef4444;
        }

        .product-details {
            list-style: none;
            margin-bottom: 25px;
        }

        .product-details li {
            padding: 8px 0;
            color: #475569;
            border-bottom: 1px solid #f1f5f9;
        }

        .product-details li:last-child {
            border-bottom: none;
        }

        .btn-back {
            background: #f1f5f9;
            color: #475569;
            padding: 8px 20px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.8rem;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            background: #e2e8f0;
        }

        /* Footer */
        .footer {
            background: #0f172a;
            color: #94a3b8;
            padding: 30px 2rem;
            margin-top: 40px;
            text-align: center;
            font-size: 0.75rem;
        }

        @media (max-width: 768px) {
            .product-container {
                margin: 20px;
            }

            .product-body {
                padding: 20px;
            }

            .product-price {
                font-size: 1.3rem;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="logo">
            <img src="/lizas-bakeshop/assets/images/liza-logo.jpg" alt="Liza's Bakeshop" class="logo-img">
            <h1>Liza's <span>BAKESHOP</span></h1>
        </div>
        <div class="nav-links">
            <a href="/lizas-bakeshop/">Home</a>
            <a href="/lizas-bakeshop/#products">Products</a>
            <a href="/lizas-bakeshop/#contact">Contact</a>
            <a href="/lizas-bakeshop/?login=1" class="btn-login-nav">Login</a>
        </div>
    </nav>

    <div class="product-container">
        <div class="product-header">
            <h1><?= htmlspecialchars($product['name']) ?></h1>
        </div>
        <div class="product-body">
            <div class="product-price">₱<?= number_format($product['price'], 2) ?></div>
            <div class="product-stock <?= $stock_class ?>">
                <?= $stock_text ?> (<?= $product['stock'] ?> pieces available)
            </div>

            <ul class="product-details">
                <li><i class="fa-solid fa-check"></i> Freshly baked <?= htmlspecialchars($product['name']) ?> made with quality ingredients.</li>
                <li><i class="fa-solid fa-check"></i> Perfect for any occasion - birthdays, parties, or everyday treats.</li>
                <li><i class="fa-solid fa-check"></i> Available for pickup in San Miguel, Bulacan.</li>
                <li><i class="fa-solid fa-check"></i> Made with love since 1989.</li>
            </ul>

            <a href="/lizas-bakeshop/" class="btn-back">
                <i class="fas fa-arrow-left"></i> Back to Products
            </a>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2024 Liza's Bakeshop. All rights reserved. | Tecson St. Brgy. Poblacion, San Miguel, Bulacan</p>
    </footer>

</body>

</html>