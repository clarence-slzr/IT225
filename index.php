<?php
date_default_timezone_set('Asia/Manila');
session_start();

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: /lizas-bakeshop/admin/dashboard.php");
    } else {
        header("Location: /lizas-bakeshop/cashier/dashboard.php");
    }
    exit();
}

// Check if showing login form (default is landing page)
$show_login = isset($_GET['login']) ? true : false;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liza's Bakeshop - Est. 1989 | San Miguel, Bulacan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --cream: #FFF9F0;
            --warm-white: #FEFAF5;
            --sand: #EADBC6;
            --terracotta: #C17A4D;
            --terracotta-dark: #A5643C;
            --deep-brown: #5C3E2B;
            --charcoal: #2D2A26;
            --soft-gray: #F5F2EE;
            --success-green: #2E7D64;
            --border-light: #EAE2D9;
            --shadow-sm: 0 8px 20px rgba(0, 0, 0, 0.02), 0 2px 6px rgba(0, 0, 0, 0.03);
            --shadow-md: 0 12px 28px rgba(0, 0, 0, 0.05), 0 2px 4px rgba(0, 0, 0, 0.02);
            --shadow-hover: 0 20px 32px -12px rgba(92, 62, 43, 0.12);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(180deg, var(--warm-white) 0%, #FDF9F3 100%);
            color: var(--charcoal);
            line-height: 1.5;
        }

        h1,
        h2,
        h3,
        h4,
        .logo h1,
        .hero-content h1,
        .section-header h2 {
            font-family: 'Playfair Display', serif;
            letter-spacing: -0.02em;
        }

        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 32px;
        }

        /* Navigation */
        .navbar {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(4px);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            box-shadow: var(--shadow-sm);
            border-bottom: 1px solid var(--border-light);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-img {
            width: 48px;
            height: 48px;
            border-radius: 60px;
            object-fit: cover;
            box-shadow: var(--shadow-sm);
        }

        .logo h1 {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--deep-brown);
        }

        .logo h1 span {
            color: var(--terracotta);
            font-weight: 700;
        }

        .nav-links {
            display: flex;
            gap: 28px;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--charcoal);
            transition: color 0.2s ease;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .nav-links a:hover {
            color: var(--terracotta);
        }

        .btn-login-nav {
            background: var(--deep-brown);
            color: white !important;
            padding: 8px 24px;
            border-radius: 40px;
            transition: all 0.2s ease;
        }

        .btn-login-nav:hover {
            background: var(--terracotta);
            transform: translateY(-1px);
        }

        /* Hero Section */
        .hero {
            padding: 60px 0;
            background: linear-gradient(105deg, var(--cream) 0%, #FFF5EA 100%);
        }

        .hero-grid {
            display: flex;
            align-items: center;
            gap: 60px;
            flex-wrap: wrap;
        }

        .hero-content {
            flex: 1;
        }

        .hero-content h1 {
            font-size: 3rem;
            font-weight: 700;
            color: var(--deep-brown);
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .hero-content h1 span {
            color: var(--terracotta);
        }

        .hero-content p {
            font-size: 1rem;
            color: #5A4A3A;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .rating-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: white;
            padding: 8px 20px;
            border-radius: 60px;
            margin-bottom: 24px;
            box-shadow: var(--shadow-sm);
            font-size: 0.85rem;
            font-weight: 500;
        }

        .rating-badge i {
            color: #F4B942;
        }

        .btn-order-now {
            background: var(--terracotta);
            color: white;
            padding: 12px 32px;
            border-radius: 48px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.2s ease;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        .btn-order-now:hover {
            background: var(--terracotta-dark);
            transform: translateY(-2px);
            box-shadow: var(--shadow-hover);
        }

        .hero-image {
            flex: 1;
            text-align: center;
        }

        .hero-image i {
            font-size: 180px;
            color: var(--terracotta);
            opacity: 0.85;
            filter: drop-shadow(0 12px 18px rgba(92, 62, 43, 0.1));
        }

        /* Products Section */
        .food-items {
            padding: 80px 0;
            background: white;
        }

        .section-header {
            text-align: center;
            margin-bottom: 48px;
        }

        .section-header h2 {
            font-size: 2.2rem;
            color: var(--deep-brown);
            margin-bottom: 12px;
        }

        .section-header h2 i {
            color: var(--terracotta);
            margin-right: 12px;
        }

        .section-header p {
            color: #6C5B4C;
            max-width: 600px;
            margin: 0 auto;
            font-size: 1rem;
        }

        .food-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 32px;
        }

        .food-card {
            background: white;
            border-radius: 28px;
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid var(--border-light);
            box-shadow: var(--shadow-sm);
            position: relative;
        }

        .food-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-hover);
            border-color: var(--sand);
        }

        .best-seller-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: var(--terracotta);
            color: white;
            padding: 5px 12px;
            border-radius: 40px;
            font-size: 0.7rem;
            font-weight: 600;
            z-index: 2;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .stock-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            padding: 5px 12px;
            border-radius: 40px;
            font-size: 0.7rem;
            font-weight: 600;
            z-index: 2;
        }

        .stock-in {
            background: #E9F6EF;
            color: var(--success-green);
        }

        .stock-low {
            background: #FFF0E0;
            color: #C27E3A;
        }

        .food-img {
            height: 200px;
            background: var(--soft-gray);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .food-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .food-card:hover .food-img img {
            transform: scale(1.03);
        }

        .food-info {
            padding: 20px;
        }

        .food-info h3 {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--deep-brown);
            margin-bottom: 8px;
        }

        .food-price {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--terracotta);
            margin-bottom: 12px;
        }

        .btn-view {
            background: var(--soft-gray);
            color: var(--deep-brown);
            padding: 8px 18px;
            border-radius: 40px;
            text-decoration: none;
            font-size: 0.8rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .btn-view:hover {
            background: var(--terracotta);
            color: white;
        }

        .view-all {
            text-align: center;
            margin-top: 48px;
        }

        .btn-view-all {
            background: var(--terracotta);
            color: white;
            padding: 12px 32px;
            border-radius: 48px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.2s ease;
        }

        .btn-view-all:hover {
            background: var(--terracotta-dark);
            transform: translateY(-2px);
        }

        /* Why Choose Us */
        .why-choose-us {
            background: var(--cream);
            padding: 80px 0;
        }

        .why-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
        }

        .why-card {
            text-align: center;
            padding: 24px;
            transition: all 0.2s ease;
            background: white;
            border-radius: 24px;
            box-shadow: var(--shadow-sm);
        }

        .why-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-md);
        }

        .why-card i {
            font-size: 48px;
            color: var(--terracotta);
            margin-bottom: 20px;
        }

        .why-card h3 {
            font-size: 1.2rem;
            color: var(--deep-brown);
            margin-bottom: 8px;
        }

        .why-card p {
            color: #6C5B4C;
            font-size: 0.9rem;
        }

        /* Stats Counter */
        .stats-counter {
            background: var(--deep-brown);
            padding: 60px 0;
            color: white;
        }

        .stats-container {
            max-width: 1000px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 40px;
            text-align: center;
        }

        .stat-box i {
            font-size: 48px;
            margin-bottom: 16px;
            opacity: 0.9;
        }

        .stat-box h3 {
            font-size: 2.2rem;
            font-weight: 700;
            font-family: 'Playfair Display', serif;
            margin-bottom: 8px;
        }

        .stat-box p {
            font-size: 0.85rem;
            opacity: 0.8;
        }

        /* Contact & Map */
        .contact-map {
            padding: 80px 0;
            background: white;
        }

        .contact-map-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 48px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .map-container h3 {
            font-size: 1.3rem;
            color: var(--deep-brown);
            margin-bottom: 20px;
        }

        .map-container h3 i {
            color: var(--terracotta);
            margin-right: 8px;
        }

        .map-container iframe {
            width: 100%;
            border-radius: 20px;
            border: 1px solid var(--border-light);
        }

        .map-container p {
            margin-top: 12px;
            color: #6C5B4C;
            font-size: 0.85rem;
        }

        /* Social Feed */
        .social-feed {
            background: var(--soft-gray);
            padding: 60px 0;
        }

        .feed-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .fb-page {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }

        /* Back to Top - Simple PHP version (no JS) */
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--deep-brown);
            color: white;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            z-index: 99;
            box-shadow: var(--shadow-sm);
            transition: all 0.2s ease;
        }

        .back-to-top:hover {
            background: var(--terracotta);
            transform: translateY(-3px);
        }

        /* CTA Section */
        .cta {
            background: linear-gradient(105deg, var(--terracotta) 0%, var(--terracotta-dark) 100%);
            padding: 64px 0;
            text-align: center;
            color: white;
        }

        .cta h2 {
            font-size: 2rem;
            margin-bottom: 16px;
        }

        .cta p {
            margin-bottom: 28px;
            opacity: 0.9;
        }

        .btn-cta {
            background: white;
            color: var(--terracotta);
            padding: 12px 32px;
            border-radius: 48px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.2s ease;
        }

        .btn-cta:hover {
            background: var(--deep-brown);
            color: white;
            transform: translateY(-2px);
        }

        /* Login Section */
        .login-section {
            min-height: 90vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            background: linear-gradient(135deg, var(--cream) 0%, #FFF5EA 100%);
        }

        .login-container {
            width: 100%;
            max-width: 420px;
        }

        .login-box {
            background: white;
            border-radius: 32px;
            padding: 40px 36px;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--border-light);
        }

        .login-logo {
            text-align: center;
            margin-bottom: 28px;
        }

        .login-logo-img {
            width: 70px;
            height: 70px;
            border-radius: 70px;
            object-fit: cover;
            margin-bottom: 12px;
        }

        .login-logo h2 {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--deep-brown);
            margin: 0;
        }

        .error-message {
            background: #FEF3F2;
            border-left: 4px solid #D9534F;
            padding: 12px 16px;
            border-radius: 14px;
            font-size: 0.8rem;
            color: #B33;
            margin-bottom: 24px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 0.85rem;
            color: var(--deep-brown);
        }

        .form-group input {
            width: 100%;
            padding: 14px 16px;
            border: 1.5px solid var(--border-light);
            border-radius: 60px;
            font-size: 0.9rem;
            transition: all 0.2s ease;
            font-family: 'Inter', sans-serif;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--terracotta);
            box-shadow: 0 0 0 3px rgba(193, 122, 77, 0.1);
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: var(--terracotta);
            color: white;
            border: none;
            border-radius: 60px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 8px;
        }

        .btn-login:hover {
            background: var(--terracotta-dark);
            transform: translateY(-1px);
        }

        /* Footer */
        .footer {
            background: #1E1C19;
            color: #CBC3B5;
            padding: 56px 2rem 32px;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 48px;
            margin-bottom: 48px;
        }

        .footer-col h4 {
            color: white;
            margin-bottom: 18px;
            font-size: 1rem;
        }

        .footer-col p,
        .footer-col a {
            font-size: 0.85rem;
            color: #B6AA9A;
            text-decoration: none;
            display: block;
            margin-bottom: 10px;
            transition: color 0.2s ease;
        }

        .footer-col a:hover {
            color: var(--terracotta);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 28px;
            border-top: 1px solid #3A3530;
            font-size: 0.75rem;
        }

        /* Smooth scroll effect - pure CSS */
        html {
            scroll-behavior: smooth;
        }

        @media (max-width: 768px) {
            .container {
                padding: 0 24px;
            }

            .hero-content h1 {
                font-size: 2rem;
            }

            .hero-image i {
                font-size: 120px;
            }

            .section-header h2 {
                font-size: 1.8rem;
            }

            .navbar {
                flex-direction: column;
            }

            .nav-links {
                justify-content: center;
            }

            .hero-grid {
                flex-direction: column;
                text-align: center;
            }

            .hero-buttons {
                justify-content: center;
            }

            .contact-map-grid {
                grid-template-columns: 1fr;
            }

            .stats-container {
                gap: 24px;
            }
        }
    </style>
</head>

<body>

    <?php if (!$show_login): ?>
        <!-- LANDING PAGE CONTENT -->
        <nav class="navbar">
            <div class="logo">
                <img src="/lizas-bakeshop/assets/images/liza-logo.jpg" alt="Liza's Bakeshop" class="logo-img">
                <h1>Liza's <span>BAKESHOP</span></h1>
            </div>
            <div class="nav-links">
                <a href="#">Home</a>
                <a href="#products">Products</a>
                <a href="#contact">Contact</a>
                <a href="?login=1" class="btn-login-nav">Login <i class="fas fa-arrow-right-to-bracket"></i></a>
            </div>
        </nav>

        <section class="hero">
            <div class="container hero-grid">
                <div class="hero-content">
                    <div class="rating-badge">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                        <span>94% recommend · 1,000+ happy customers</span>
                    </div>
                    <h1>Freshly Baked <br><span>Delights Since 1989</span></h1>
                    <p>Located at Tecson St. Brgy. Poblacion, San Miguel, Bulacan. Serving quality baked goods made with love for over three decades.</p>
                    <a href="?login=1" class="btn-order-now">Order Now <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="hero-image">
                    <i class="fas fa-bread-slice"></i>
                </div>
            </div>
        </section>

        <!-- Products Section -->
        <section class="food-items" id="products">
            <div class="container">
                <div class="section-header">
                    <h2><i class="fas fa-utensils"></i> Our Best Seller Products</h2>
                    <p>Our fresh baked goods are made with love and quality ingredients</p>
                </div>

                <div class="food-grid">
                    <!-- Biscocho Regular - ID 1 -->
                    <div class="food-card">
                        <div class="best-seller-badge">Best Seller</div>
                        <div class="stock-badge stock-in">In Stock</div>
                        <div class="food-img">
                            <img src="/lizas-bakeshop/assets/images/products/regularbiscocho.jpg" alt="Biscocho Regular">
                        </div>
                        <div class="food-info">
                            <h3>Biscocho Regular</h3>
                            <div class="food-price">₱30.00</div>
                            <a href="/lizas-bakeshop/product-details.php?id=1" class="btn-view">View Details <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>

                    <!-- Biscocho Premium - ID 2 -->
                    <div class="food-card">
                        <div class="best-seller-badge">Best Seller</div>
                        <div class="stock-badge stock-in">In Stock</div>
                        <div class="food-img">
                            <img src="/lizas-bakeshop/assets/images/products/premiumbiscocho.jpg" alt="Biscocho Premium">
                        </div>
                        <div class="food-info">
                            <h3>Biscocho Premium</h3>
                            <div class="food-price">₱35.00</div>
                            <a href="/lizas-bakeshop/product-details.php?id=2" class="btn-view">View Details <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>

                    <!-- Mamon Tostado - ID 9 -->
                    <div class="food-card">
                        <div class="best-seller-badge">Best Seller</div>
                        <div class="stock-badge stock-in">In Stock</div>
                        <div class="food-img">
                            <img src="/lizas-bakeshop/assets/images/products/mamontostado.jpg" alt="Mamon Tostado">
                        </div>
                        <div class="food-info">
                            <h3>Mamon Tostado</h3>
                            <div class="food-price">₱45.00</div>
                            <a href="/lizas-bakeshop/product-details.php?id=9" class="btn-view">View Details <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>

                    <!-- Spanish Bread - ID 18 -->
                    <div class="food-card">
                        <div class="stock-badge stock-in">In Stock</div>
                        <div class="food-img">
                            <img src="/lizas-bakeshop/assets/images/products/spanishbread.jpg" alt="Spanish Bread">
                        </div>
                        <div class="food-info">
                            <h3>Spanish Bread</h3>
                            <div class="food-price">₱90.00</div>
                            <a href="/lizas-bakeshop/product-details.php?id=18" class="btn-view">View Details <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>

                    <!-- Ube Brazo Cake - ID 214 -->
                    <div class="food-card">
                        <div class="best-seller-badge">Best Seller</div>
                        <div class="stock-badge stock-in">In Stock</div>
                        <div class="food-img">
                            <img src="/lizas-bakeshop/assets/images/products/ubebrazo.jpg" alt="Ube Brazo Cake">
                        </div>
                        <div class="food-info">
                            <h3>Ube Brazo Cake</h3>
                            <div class="food-price">₱540.00</div>
                            <a href="/lizas-bakeshop/product-details.php?id=214" class="btn-view">View Details <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>

                    <!-- New York Cheesecake - ID 245 -->
                    <div class="food-card">
                        <div class="stock-badge stock-in">In Stock</div>
                        <div class="food-img">
                            <img src="/lizas-bakeshop/assets/images/products/nyc.jpg" alt="New York Cheesecake">
                        </div>
                        <div class="food-info">
                            <h3>New York Cheesecake</h3>
                            <div class="food-price">₱1,300.00</div>
                            <a href="/lizas-bakeshop/product-details.php?id=245" class="btn-view">View Details <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>

                    <!-- Beef Baked Mac - ID 54 -->
                    <div class="food-card">
                        <div class="stock-badge stock-in">In Stock</div>
                        <div class="food-img">
                            <img src="/lizas-bakeshop/assets/images/products/bakemac.jpg" alt="Beef Baked Mac">
                        </div>
                        <div class="food-info">
                            <h3>Beef Baked Mac</h3>
                            <div class="food-price">₱375.00</div>
                            <a href="/lizas-bakeshop/product-details.php?id=54" class="btn-view">View Details <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>

                   

                    <!-- Yema Brazo Cake - ID 211 -->
                    <div class="food-card">
                        <div class="stock-badge stock-low">Low Stock</div>
                        <div class="food-img">
                            <img src="/lizas-bakeshop/assets/images/products/brazodemercedes.jpg" alt="Yema Brazo Cake">
                        </div>
                        <div class="food-info">
                            <h3>Yema Brazo Cake</h3>
                            <div class="food-price">₱540.00</div>
                            <a href="/lizas-bakeshop/product-details.php?id=211" class="btn-view">View Details <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="view-all">
            <a href="?login=1" class="btn-view-all">View All Products <i class="fas fa-arrow-right"></i></a>
        </div>
        </div>
        </section>

        <!-- Why Choose Us Section -->
        <section class="why-choose-us">
            <div class="container">
                <div class="section-header">
                    <h2><i class="fas fa-heart"></i> Why Choose Us?</h2>
                    <p>We take pride in delivering quality baked goods that keep our customers coming back</p>
                </div>
                <div class="why-container">
                    <div class="why-card">
                        <i class="fas fa-seedling"></i>
                        <h3>Quality Ingredients</h3>
                        <p>We use only the finest and freshest ingredients in all our baked goods.</p>
                    </div>
                    <div class="why-card">
                        <i class="fas fa-truck-fast"></i>
                        <h3>Fast Delivery</h3>
                        <p>Quick and reliable delivery service right to your doorstep.</p>
                    </div>
                    <div class="why-card">
                        <i class="fas fa-tag"></i>
                        <h3>Affordable Price</h3>
                        <p>Quality baked goods at prices that won't break the bank.</p>
                    </div>
                    <div class="why-card">
                        <i class="fas fa-heart"></i>
                        <h3>Freshly Baked Daily</h3>
                        <p>All our products are baked fresh every morning, never frozen.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats Counter Section -->
        <section class="stats-counter">
            <div class="container stats-container">
                <div class="stat-box">
                    <i class="fas fa-calendar-alt"></i>
                    <h3>1989</h3>
                    <p>Year Established</p>
                </div>
                <div class="stat-box">
                    <i class="fas fa-smile"></i>
                    <h3>1,000+</h3>
                    <p>Happy Customers</p>
                </div>
                <div class="stat-box">
                    <i class="fas fa-shopping-cart"></i>
                    <h3>5,000+</h3>
                    <p>Orders Delivered</p>
                </div>
                <div class="stat-box">
                    <i class="fas fa-cake"></i>
                    <h3>50+</h3>
                    <p>Baked Products</p>
                </div>
            </div>
        </section>

        <!-- Contact & Map Section -->
        <section class="contact-map" id="contact">
            <div class="container contact-map-grid">
                <div class="map-container">
                    <h3><i class="fas fa-map-marker-alt"></i> Our Location</h3>
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d12312.4!2d120.95!3d15.1!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3396f8a4d5e8d4f1%3A0x8b2e5a1d3f6b9c7a!2sSan%20Miguel%2C%20Bulacan!5e0!3m2!1sen!2sph!4v1700000000000!5m2!1sen!2sph"
                        width="100%"
                        height="300"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy">
                    </iframe>
                    <p><i class="fas fa-location-dot"></i> Tecson St. Brgy. Poblacion, San Miguel, Bulacan, 3011</p>
                    <p><i class="fas fa-phone"></i> 0917 514 3444</p>
                    <p><i class="fas fa-clock"></i> Open daily: 8AM - 8PM (Sun: 9AM - 6PM)</p>
                </div>
            </div>
        </section>

        <!-- Facebook Social Feed -->
        <section class="social-feed">
            <div class="container feed-container">
                <div class="section-header">
                    <h2><i class="fab fa-facebook" style="color: #1877f2;"></i> Follow Us on Facebook</h2>
                    <p>Stay updated with our latest products and promos</p>
                </div>
                <div class="fb-page" data-href="https://www.facebook.com/LizasBakeshopSanMiguel/"
                    data-tabs="timeline"
                    data-width="500"
                    data-height="400"
                    data-small-header="true"
                    data-adapt-container-width="true"
                    data-hide-cover="false"
                    data-show-facepile="true">
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="cta">
            <div class="container">
                <h2>Craving for something delicious?</h2>
                <p>Order now and experience the taste of freshly baked goodness!</p>
                <a href="?login=1" class="btn-cta">Order Now <i class="fas fa-arrow-right"></i></a>
            </div>
        </section>

    <?php else: ?>
        <!-- LOGIN PAGE CONTENT - Admin and Cashier only -->
        <div class="login-section">
            <div class="login-container">
                <div class="login-box">
                    <div class="login-logo">
                        <img src="/lizas-bakeshop/assets/images/liza-logo.jpg" alt="Liza's Bakeshop Logo" class="login-logo-img">
                        <h2>Liza's Bakeshop</h2>
                    </div>
                    <?php if (isset($_GET['error']) && $_GET['error'] == 'invalid'): ?>
                        <div class="error-message">Invalid username or password</div>
                    <?php endif; ?>
                    <form action="actions/auth/login.php" method="POST">
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" id="username" required autofocus>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" id="password" required>
                        </div>
                        <button type="submit" class="btn-login">Login</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Back to Top Button - Pure HTML/CSS, no JS -->
    <a href="#" class="back-to-top">
        <i class="fas fa-arrow-up"></i>
    </a>

    <!-- Footer -->
    <footer class="footer">
        <div class="container footer-container">
            <div class="footer-col">
                <h4>Liza's Bakeshop</h4>
                <p><i class="fas fa-map-marker-alt"></i> Tecson St. Brgy. Poblacion, San Miguel, Bulacan</p>
                <p><i class="fas fa-phone"></i> 0917 514 3444</p>
                <p><i class="fas fa-envelope"></i> lizasbakeshop@gmail.com</p>
            </div>
            <div class="footer-col">
                <h4>Quick Links</h4>
                <a href="#"><i class="fas fa-home"></i> Home</a>
                <a href="#products"><i class="fas fa-bag-shopping"></i> Products</a>
                <a href="#contact"><i class="fas fa-phone"></i> Contact</a>
            </div>
            <div class="footer-col">
                <h4>Business Hours</h4>
                <p>Monday - Saturday: 8AM - 8PM</p>
                <p>Sunday: 9AM - 6PM</p>
            </div>
            <div class="footer-col">
                <h4>Follow Us</h4>
                <a href="https://www.facebook.com/LizasBakeshopSanMiguel/" target="_blank"><i class="fab fa-facebook"></i> Facebook</a>
                <a href="#"><i class="fab fa-instagram"></i> Instagram</a>
                <a href="#"><i class="fab fa-facebook-messenger"></i> Messenger</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 Liza's Bakeshop. All rights reserved. | Owned by Mahrilag G. Nagalinngam</p>
        </div>
    </footer>

    <!-- Facebook SDK for Page Plugin (required for Facebook feed) -->
    <div id="fb-root"></div>
    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v18.0"></script>
</body>

</html>