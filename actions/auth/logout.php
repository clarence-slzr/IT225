<?php
session_start();

if (!isset($_GET['confirm'])) {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <title>Logout | Liza's Bakeshop</title>
        <link rel="stylesheet" href="/lizas-bakeshop/assets/css/style.css">
        <style>
            .logout-container {
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                background: #f4f6f9;
                padding: 20px;
            }

            .logout-box {
                background: white;
                border-radius: 12px;
                padding: 40px 35px;
                text-align: center;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
                border: 1px solid #e2e8f0;
                max-width: 400px;
                width: 100%;
            }

            .login-logo-img {
                width: 70px;
                height: 70px;
                border-radius: 50%;
                object-fit: cover;
                margin-bottom: 15px;
            }

            .login-logo h1 {
                margin: 0;
                font-size: 1.3rem;
                color: #1e293b;
                font-weight: 600;
            }

            .logout-box p {
                margin: 25px 0;
                font-size: 0.95rem;
                color: #475569;
            }

            .logout-buttons {
                display: flex;
                gap: 12px;
                justify-content: center;
            }

            .btn-logout-yes,
            .btn-logout-no {
                padding: 10px 24px;
                border-radius: 6px;
                text-decoration: none;
                font-weight: 500;
                font-size: 0.85rem;
                transition: all 0.2s ease;
                cursor: pointer;
            }

            .btn-logout-yes {
                background: #dc2626;
                color: white;
                border: none;
            }

            .btn-logout-yes:hover {
                background: #b91c1c;
            }

            .btn-logout-no {
                background: #f1f5f9;
                color: #475569;
                border: 1px solid #e2e8f0;
            }

            .btn-logout-no:hover {
                background: #e2e8f0;
            }

            @media (max-width: 480px) {
                .logout-box {
                    padding: 30px 20px;
                }

                .logout-buttons {
                    flex-direction: column;
                    gap: 10px;
                }
            }
        </style>
    </head>

    <body>
        <div class="logout-container">
            <div class="logout-box">
                <div class="login-logo">
                    <img src="/lizas-bakeshop/assets/images/liza-logo.jpg" alt="Liza's Bakeshop Logo" class="login-logo-img">
                    <h1>Liza's Bakeshop</h1>
                </div>
                <p>Are you sure you want to logout?</p>
                <div class="logout-buttons">
                    <a href="?confirm=1" class="btn-logout-yes">Yes, Logout</a>
                    <a href="/lizas-bakeshop/dashboard.php" class="btn-logout-no">Cancel</a>
                </div>
            </div>
        </div>
    </body>

    </html>
<?php
    exit();
}

session_destroy();
header("Location: /lizas-bakeshop/index.php");
exit();
?>