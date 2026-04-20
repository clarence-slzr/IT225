<?php
date_default_timezone_set('Asia/Manila');

require_once 'includes/auth.php';
require_once 'includes/db.php';
require_once 'includes/header.php';

// Kunin ang mga stats para sa dashboard
$pending = $conn->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
$today = $conn->query("SELECT SUM(total_amount) FROM orders WHERE DATE(order_date) = CURDATE() AND status = 'completed'")->fetchColumn();
$totalOrders = $conn->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalProducts = $conn->query("SELECT COUNT(*) FROM products")->fetchColumn();

$completedOrders = $conn->query("SELECT COUNT(*) FROM orders WHERE status = 'completed'")->fetchColumn();
$lowStock = $conn->query("SELECT COUNT(*) FROM products WHERE stock < 10 AND stock > 0")->fetchColumn();
$outOfStock = $conn->query("SELECT COUNT(*) FROM products WHERE stock = 0")->fetchColumn();
$recentOrders = $conn->query("SELECT * FROM orders ORDER BY order_date DESC LIMIT 5")->fetchAll();

$best = $conn->query("
    SELECT p.name, SUM(oi.quantity) as sold, p.price, p.stock 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    JOIN orders o ON oi.order_id = o.id 
    WHERE o.status = 'completed' 
    GROUP BY p.id 
    ORDER BY sold DESC 
    LIMIT 5
")->fetchAll();

$monthlySales = $conn->query("
    SELECT SUM(total_amount) as total 
    FROM orders 
    WHERE status = 'completed' 
    AND MONTH(order_date) = MONTH(CURDATE()) 
    AND YEAR(order_date) = YEAR(CURDATE())
")->fetchColumn();
?>

<div class="dashboard-container">
    <div class="stats-grid">
        <div class="stat-card pending-card">
            <div class="stat-icon"><i class="fa-regular fa-hourglass"></i></div>
            <div class="stat-content">
                <h3>Pending Orders</h3>
                <p class="stat-number"><?= $pending ?></p>
                <?php if (isAdmin()): ?>
                    <a href="/lizas-bakeshop/admin/orders.php?status=pending" class="stat-link">View Orders →</a>
                <?php else: ?>
                    <a href="/lizas-bakeshop/cashier/orders.php?status=pending" class="stat-link">View Orders →</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="stat-card sales-card">
            <div class="stat-icon"><i class="fa-solid fa-peso-sign"></i></div>
            <div class="stat-content">
                <h3>Today's Sales</h3>
                <p class="stat-number">₱<?= number_format($today ?: 0, 2) ?></p>
                <?php if (isAdmin()): ?>
                    <a href="/lizas-bakeshop/admin/sales-report.php" class="stat-link">View Report →</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="stat-card orders-card">
            <div class="stat-icon"><i class="fa-solid fa-box-archive"></i></div>
            <div class="stat-content">
                <h3>Total Orders</h3>
                <p class="stat-number"><?= $totalOrders ?></p>
                <a href="/lizas-bakeshop/orders.php" class="stat-link">View All →</a>
            </div>
        </div>

        <div class="stat-card products-card">
            <div class="stat-icon"><i class="fa-solid fa-cake-candles"></i></div>
            <div class="stat-content">
                <h3>Products</h3>
                <p class="stat-number"><?= $totalProducts ?></p>
                <?php if (isAdmin()): ?>
                    <a href="/lizas-bakeshop/admin/products.php" class="stat-link">Manage →</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="stats-row">
        <div class="mini-stat">
            <div class="mini-stat-icon"><i class="fas fa-check-circle"></i></div>
            <div class="mini-stat-info">
                <span class="mini-stat-value"><?= $completedOrders ?></span>
                <span class="mini-stat-label">Completed Orders</span>
            </div>
        </div>
        <div class="mini-stat">
            <div class="mini-stat-icon"><i class="fas fa-calendar-alt"></i></div>
            <div class="mini-stat-info">
                <span class="mini-stat-value">₱<?= number_format($monthlySales ?: 0, 2) ?></span>
                <span class="mini-stat-label">This Month</span>
            </div>
        </div>
        <div class="mini-stat warning">
            <div class="mini-stat-icon"><i class="fas fa-exclamation-triangle"></i></div>
            <div class="mini-stat-info">
                <span class="mini-stat-value"><?= $lowStock ?></span>
                <span class="mini-stat-label">Low Stock Items</span>
            </div>
        </div>
        <div class="mini-stat danger">
            <div class="mini-stat-icon"><i class="fas fa-times-circle"></i></div>
            <div class="mini-stat-info">
                <span class="mini-stat-value"><?= $outOfStock ?></span>
                <span class="mini-stat-label">Out of Stock</span>
            </div>
        </div>
    </div>

    <div class="dashboard-two-columns">
        <div class="dashboard-card">
            <div class="card-header">
                <h3><i class="fas fa-trophy"></i> Top 5 Best Sellers</h3>
                <span class="card-badge">All Time</span>
            </div>
            <div class="table-responsive">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Product Name</th>
                            <th>Quantity Sold</th>
                            <th>Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($best) > 0): ?>
                            <?php $rank = 1;
                            foreach ($best as $row): $revenue = $row['sold'] * $row['price']; ?>
                                <tr>
                                    <td class="rank-cell"><?= $rank ?></td>
                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                    <td class="text-center"><?= $row['sold'] ?> units</td>
                                    <td class="amount">₱<?= number_format($revenue, 2) ?></td>
                                </tr>
                            <?php $rank++;
                            endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4">No sales data yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-header">
                <h3><i class="fas fa-clock"></i> Recent Orders</h3>
                <a href="/lizas-bakeshop/cashier/orders.php" class="view-all-link">View All →</a>
            </div>
            <div class="table-responsive">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>Order No.</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($recentOrders) > 0): ?>
                            <?php foreach ($recentOrders as $order): ?>
                                <tr>
                                    <td class="order-number">No. <?= $order['id'] ?></td>
                                    <td><?= htmlspecialchars(ucwords($order['customer_name'])) ?></td>
                                    <td class="amount">₱<?= number_format($order['total_amount'], 2) ?></td>
                                    <td><span class="status-badge status-<?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4">No orders yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .dashboard-container {
        display: flex;
        flex-direction: column;
        gap: 25px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 20px;
    }

    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        border: 1px solid #e2e8f0;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    }

    .stat-icon {
        width: 55px;
        height: 55px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
    }

    .pending-card .stat-icon {
        background: #fffbeb;
        color: #f59e0b;
    }

    .sales-card .stat-icon {
        background: #ecfdf5;
        color: #10b981;
    }

    .orders-card .stat-icon {
        background: #fef5e8;
        color: #d4a373;
    }

    .products-card .stat-icon {
        background: #f1f5f9;
        color: #475569;
    }

    .stat-content h3 {
        font-size: 0.75rem;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .stat-number {
        font-size: 1.8rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 8px;
    }

    .stat-link {
        font-size: 0.75rem;
        color: #d4a373;
        text-decoration: none;
    }

    .stat-link:hover {
        color: #b88b5a;
        text-decoration: underline;
    }

    .stats-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 15px;
        margin-bottom: 20px;
    }

    .mini-stat {
        background: white;
        border-radius: 12px;
        padding: 15px;
        display: flex;
        align-items: center;
        gap: 12px;
        border: 1px solid #e2e8f0;
    }

    .mini-stat-icon {
        width: 40px;
        height: 40px;
        background: #fef5e8;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: #d4a373;
    }

    .mini-stat.warning .mini-stat-icon {
        background: #fffbeb;
        color: #f59e0b;
    }

    .mini-stat.danger .mini-stat-icon {
        background: #fef2f2;
        color: #ef4444;
    }

    .mini-stat-value {
        font-size: 1.2rem;
        font-weight: 700;
        color: #1e293b;
    }

    .mini-stat-label {
        font-size: 0.7rem;
        color: #64748b;
        text-transform: uppercase;
    }

    .dashboard-two-columns {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
    }

    .dashboard-card {
        background: white;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }

    .card-header {
        background: #f8fafc;
        padding: 15px 20px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
    }

    .card-header h3 {
        font-size: 1rem;
        color: #1e293b;
    }

    .card-header h3 i {
        color: #d4a373;
        margin-right: 8px;
    }

    .card-badge,
    .view-all-link {
        background: #d4a373;
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        text-decoration: none;
    }

    .view-all-link {
        background: #f1f5f9;
        color: #475569;
    }

    .dashboard-table {
        width: 100%;
        border-collapse: collapse;
    }

    .dashboard-table th,
    .dashboard-table td {
        padding: 12px 15px;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
    }

    .dashboard-table th {
        background: white;
        font-weight: 600;
        color: #475569;
        font-size: 0.75rem;
        text-transform: uppercase;
    }

    .rank-cell {
        text-align: center;
        width: 60px;
    }

    .rank-number {
        color: #d4a373;
    }

    .amount {
        font-weight: 600;
        color: #10b981;
        text-align: right;
    }

    .order-number {
        font-weight: 600;
        color: #d4a373;
    }

    .status-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        min-width: 85px;
        text-align: center;
    }

    .status-pending {
        background: #fffbeb;
        color: #f59e0b;
    }

    .status-completed {
        background: #ecfdf5;
        color: #10b981;
    }

    .status-refunded {
        background: #fef2f2;
        color: #ef4444;
    }

    @media (max-width: 768px) {
        .dashboard-two-columns {
            grid-template-columns: 1fr;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .stats-row {
            grid-template-columns: 1fr 1fr;
        }
    }
</style>

<?php require_once 'includes/footer.php'; ?>