<?php
// I-set ang timezone sa Pilipinas para tama ang date/time
date_default_timezone_set('Asia/Manila');
require_once '../includes/auth.php';
if (!isAdmin()) {
    header("Location: /lizas-bakeshop/dashboard.php");
    exit();
}
require_once '../includes/db.php';
require_once '../includes/header.php';

// Kunin ang daily sales data
$daily = $conn->query("
    SELECT DATE(order_date) as date, 
           COUNT(*) as total_orders, 
           SUM(total_amount) as total_sales 
    FROM orders 
    WHERE status = 'completed'
    GROUP BY DATE(order_date) 
    ORDER BY date DESC
")->fetchAll();

// Kunin ang best-selling products
$best = $conn->query("
    SELECT p.name, SUM(oi.quantity) as total_sold 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    JOIN orders o ON oi.order_id = o.id 
    WHERE o.status = 'completed'
    GROUP BY p.id 
    ORDER BY total_sold DESC
")->fetchAll();

// Get summary statistics
$totalRevenue = array_sum(array_column($daily, 'total_sales'));
$totalOrders = array_sum(array_column($daily, 'total_orders'));
$avgDailySales = count($daily) > 0 ? $totalRevenue / count($daily) : 0;
$topProduct = !empty($best) ? $best[0]['name'] : 'N/A';
$topProductQty = !empty($best) ? $best[0]['total_sold'] : 0;
?>

<div class="report-container">
    <!-- Summary Cards -->
    <div class="summary-cards">
        <div class="summary-card">
            <div class="summary-icon"><i class="fas fa-money-bill-wave"></i></div>
            <div class="summary-info">
                <h3>Total Revenue</h3>
                <p class="summary-value">₱<?= number_format($totalRevenue, 2) ?></p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon"><i class="fas fa-shopping-cart"></i></div>
            <div class="summary-info">
                <h3>Total Orders</h3>
                <p class="summary-value"><?= $totalOrders ?></p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon"><i class="fas fa-chart-line"></i></div>
            <div class="summary-info">
                <h3>Average Daily Sales</h3>
                <p class="summary-value">₱<?= number_format($avgDailySales, 2) ?></p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon"><i class="fas fa-trophy"></i></div>
            <div class="summary-info">
                <h3>Top Product</h3>
                <p class="top-product-name"><?= htmlspecialchars($topProduct) ?></p>
                <small><?= $topProductQty ?> units sold</small>
            </div>
        </div>
    </div>

    <!-- Daily Sales Table -->
    <div class="data-card">
        <div class="card-header">
            <h3><i class="fas fa-calendar-alt"></i> Daily Sales Report</h3>
            <span class="record-count"><?= count($daily) ?> records</span>
        </div>
        <div class="table-responsive">
            <table class="report-table">
                <thead>
                    <tr>
                        <th style="width: 35%; text-align: left; padding: 10px 8px;">Date</th>
                        <th style="width: 20%; text-align: left; padding: 10px 1px;">Orders</th>
                        <th style="width: 25%; text-align: left; padding: 10px 8px;">Total Sales</th>
                        <th style="width: 20%; text-align: center; padding: 10px 8px;">Average Order</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($daily) > 0): ?>
                        <?php foreach ($daily as $row):
                            $avgOrder = $row['total_orders'] > 0 ? $row['total_sales'] / $row['total_orders'] : 0;
                        ?>
                            <tr>
                                <td style="text-align: left; padding: 10px 8px;"><?= date('F j, Y', strtotime($row['date'])) ?></td>
                                <td style="text-align: left; padding-left: 1px;"><?= $row['total_orders'] ?> order<?= $row['total_orders'] != 1 ? 's' : '' ?></td>
                                <td style="text-align: left; padding: 10px 8px;">₱<?= number_format($row['total_sales'], 2) ?></td>
                                <td style="text-align: center; padding: 10px 8px;">₱<?= number_format($avgOrder, 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr class="empty-row">
                            <td colspan="4" style="text-align: center; padding: 40px;">No completed orders yet.<?php echo '?'; ?></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr class="footer-row">
                        <th style="text-align: left; padding: 10px 8px;">Total</th>
                        <th style="text-align: left; padding: 10px 25px;"><?= $totalOrders ?></th>
                        <th style="text-align: left; padding: 10px 8px;">₱<?= number_format($totalRevenue, 2) ?></th>
                        <th style="text-align: center; padding: 10px 8px;">₱<?= number_format($avgDailySales, 2) ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Best Selling Products Table -->
    <div class="data-card">
        <div class="card-header">
            <h3><i class="fas fa-trophy"></i> Best Selling Products</h3>
            <span class="record-count">Top <?= count($best) ?> products</span>
        </div>
        <div class="table-responsive">
            <table class="report-table products-table">
                <thead>
                    <tr>
                        <th style="width: 10%; text-align: center; padding: 10px 8px;">Rank</th>
                        <th style="width: 45%; text-align: left; padding: 10px 8px;">Product Name</th>
                        <th style="width: 20%; text-align: center; padding: 10px 8px;">Quantity Sold</th>
                        <th style="width: 25%; text-align: left; padding: 10px 8px;">Performance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($best) > 0): ?>
                        <?php
                        $maxQty = !empty($best) ? max(array_column($best, 'total_sold')) : 1;
                        $rank = 1;
                        foreach ($best as $row):
                            $percentage = ($row['total_sold'] / $maxQty) * 100;
                        ?>
                            <tr>
                                <td style="text-align: center; padding: 10px 8px;">
                                    <?php if ($rank == 1): ?><i class="fa-solid fa-medal" style="color: #fbbf24;"></i>
                                    <?php elseif ($rank == 2): ?><i class="fa-solid fa-medal" style="color: #9ca3af;"></i>
                                    <?php elseif ($rank == 3): ?><i class="fa-solid fa-medal" style="color: #cd7f32;"></i>
                                <?php else: ?><span class="rank-number"><?= $rank ?></span>
                                <?php endif; ?>
                                </td>
                                <td style="text-align: left; padding: 10px 8px;"><?= htmlspecialchars($row['name']) ?></td>
                                <td style="text-align: center; padding: 10px 8px;"><strong><?= $row['total_sold'] ?></strong> units</td>
                                <td style="text-align: left; padding: 10px 8px;">
                                    <div class="performance-bar">
                                        <div class="performance-fill" style="width: <?= $percentage ?>%"></div>
                                        <span class="performance-text"><?= number_format($percentage, 0) ?>%</span>
                                    </div>
                                </td>
                            </tr>
                        <?php $rank++;
                        endforeach; ?>
                    <?php else: ?>
                        <tr class="empty-row">
                            <td colspan="4" style="text-align: center; padding: 40px;">No sales data yet. Complete some orders to see best-sellers.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <style>
        .report-container {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        /* Summary Cards */
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .summary-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
            min-width: 0;
        }

        .summary-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }

        .summary-icon {
            width: 55px;
            height: 55px;
            background: #fef5e8;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
        }

        .summary-icon i {
            color: #d4a373;
            font-size: 24px;
        }

        .summary-info {
            flex: 1;
            min-width: 0;
        }

        .summary-info h3 {
            margin: 0 0 5px 0;
            font-size: 0.7rem;
            color: #64748b;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .summary-value {
            margin: 0;
            font-size: 1.3rem;
            font-weight: 700;
            color: #1e293b;
        }

        .top-product-name {
            margin: 0;
            font-size: 0.9rem;
            font-weight: 600;
            color: #1e293b;
            white-space: normal;
            word-wrap: break-word;
            overflow-wrap: break-word;
            line-height: 1.3;
        }

        .summary-info small {
            font-size: 0.65rem;
            color: #64748b;
        }

        /* Data Cards */
        .data-card {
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
            align-items: center;
        }

        .card-header h3 {
            margin: 0;
            font-size: 1rem;
            font-weight: 600;
            color: #1e293b;
        }

        .card-header h3 i {
            color: #d4a373;
            margin-right: 8px;
        }

        .record-count {
            background: #d4a373;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 500;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
        }

        .report-table th,
        .report-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
        }

        .report-table th {
            background: #ffffff;
            font-weight: 600;
            color: #475569;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e2e8f0;
        }

        .report-table tbody tr:hover {
            background: #f8fafc;
        }

        .amount {
            font-weight: 600;
            color: #10b981;
        }

        .footer-row th,
        .footer-row td {
            background: #f8fafc;
            font-weight: 600;
            border-top: 2px solid #e2e8f0;
            color: #1e293b;
        }

        .empty-row td {
            padding: 40px !important;
            color: #94a3b8;
        }

        .rank-number {
            font-size: 0.8rem;
            font-weight: 600;
            color: #d4a373;
        }

        /* Performance Bar */
        .performance-bar {
            position: relative;
            background: #e2e8f0;
            border-radius: 10px;
            height: 8px;
            width: 100%;
            max-width: 150px;
            overflow: hidden;
        }

        .performance-fill {
            background: #d4a373;
            height: 100%;
            border-radius: 10px;
            transition: width 0.5s ease;
        }

        .performance-text {
            position: absolute;
            right: 0;
            top: -18px;
            font-size: 0.7rem;
            color: #64748b;
        }

        @media (max-width: 768px) {
            .summary-cards {
                grid-template-columns: 1fr;
            }

            .report-table th,
            .report-table td {
                padding: 8px 10px;
                font-size: 0.75rem;
            }

            .performance-bar {
                max-width: 100px;
            }

            .top-product-name {
                font-size: 0.8rem;
            }

            .summary-icon {
                width: 45px;
                height: 45px;
            }

            .summary-icon i {
                font-size: 20px;
            }
        }
    </style>

    <?php require_once '../includes/footer.php'; ?>