<?php
require_once '../includes/auth.php';
if (!isAdmin()) {
    header("Location: /lizas-bakeshop/dashboard.php");
    exit();
}
require_once '../includes/db.php';
require_once '../includes/header.php';

// Get monthly sales data
$monthly = $conn->query("
    SELECT DATE_FORMAT(order_date, '%Y-%m') as month, 
           COALESCE(SUM(total_amount), 0) as total 
    FROM orders 
    WHERE status = 'completed' 
    GROUP BY DATE_FORMAT(order_date, '%Y-%m') 
    ORDER BY month DESC 
    LIMIT 6
")->fetchAll();

$months = [];
$sales = [];
foreach (array_reverse($monthly) as $row) {
    $months[] = date('M Y', strtotime($row['month'] . '-01'));
    $sales[] = (float)$row['total'];
}

// Get top products
$topProducts = $conn->query("
    SELECT p.name, SUM(oi.quantity) as sold 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    JOIN orders o ON oi.order_id = o.id 
    WHERE o.status = 'completed' 
    GROUP BY p.id 
    ORDER BY sold DESC 
    LIMIT 5
")->fetchAll();

$productNames = [];
$productSales = [];
foreach ($topProducts as $p) {
    $productNames[] = $p['name'];
    $productSales[] = (int)$p['sold'];
}

// Get total sales summary
$totalSales = $conn->query("
    SELECT COALESCE(SUM(total_amount), 0) as total 
    FROM orders 
    WHERE status = 'completed'
")->fetchColumn();

$totalOrders = $conn->query("
    SELECT COUNT(*) 
    FROM orders 
    WHERE status = 'completed'
")->fetchColumn() ?: 0;

$avgOrder = $totalOrders > 0 ? $totalSales / $totalOrders : 0;
?>

<div class="analytics-container">
    <!-- Summary Cards -->
    <div class="summary-cards">
        <div class="summary-card">
            <div class="summary-icon"><i class="fas fa-money-bill-wave"></i></div>
            <div class="summary-info">
                <h3>Total Sales</h3>
                <p>₱<?= number_format($totalSales ?: 0, 2) ?></p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon"><i class="fas fa-check-circle"></i></div>
            <div class="summary-info">
                <h3>Completed Orders</h3>
                <p><?= $totalOrders ?: 0 ?></p>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon"><i class="fas fa-chart-line"></i></div>
            <div class="summary-info">
                <h3>Average Order Value</h3>
                <p>₱<?= number_format($avgOrder ?: 0, 2) ?></p>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="charts-section">
        <div class="chart-card">
            <div class="chart-header">
                <h3><i class="fas fa-chart-line"></i> Monthly Sales Trend</h3>
                <span class="chart-badge">Last 6 Months</span>
            </div>
            <div class="chart-body">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
        
        <div class="chart-card">
            <div class="chart-header">
                <h3><i class="fas fa-trophy"></i> Top Selling Products</h3>
                <span class="chart-badge">Best Sellers</span>
            </div>
            <div class="chart-body">
                <canvas id="productsChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Sales Data Table -->
    <div class="data-table-card">
        <h3><i class="fas fa-table"></i> Monthly Sales Details</h3>
        <div class="table-responsive">
            <table class="analytics-table">
                <thead>
                    <tr>
                        <th style="text-align: left; width: 40%;">Month</th>
                        <th style="text-align: right; width: 25%;">Total Sales</th>
                        <th style="text-align: left; width: 35%;">% of Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $grandTotal = array_sum($sales);
                    foreach ($monthly as $row): 
                        $monthName = date('F Y', strtotime($row['month'] . '-01'));
                        $percentage = $grandTotal > 0 ? ($row['total'] / $grandTotal) * 100 : 0;
                    ?>
                    <tr>
                        <td style="text-align: left;"><?= $monthName ?></td>
                        <td class="amount" style="text-align: right;">₱<?= number_format($row['total'] ?: 0, 2) ?></td>
                        <td style="text-align: left;">
                            <div class="percentage-bar">
                                <div class="percentage-fill" style="width: <?= $percentage ?>%"></div>
                                <span class="percentage-text"><?= number_format($percentage, 1) ?>%</span>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Monthly Sales Chart
        const salesCtx = document.getElementById('salesChart').getContext('2d');
        new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: <?= json_encode($months) ?>,
                datasets: [{
                    label: 'Sales Revenue (₱)',
                    data: <?= json_encode($sales) ?>,
                    backgroundColor: 'rgba(212, 163, 115, 0.1)',
                    borderColor: '#d4a373',
                    borderWidth: 3,
                    pointBackgroundColor: '#d4a373',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { position: 'top' },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return '₱' + context.raw.toLocaleString();
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '₱' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
        
        // Products Chart
        const productsCtx = document.getElementById('productsChart').getContext('2d');
        new Chart(productsCtx, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode($productNames) ?>,
                datasets: [{
                    data: <?= json_encode($productSales) ?>,
                    backgroundColor: ['#d4a373', '#e8c48a', '#c49a6c', '#b88b5a', '#a67c52'],
                    borderWidth: 0,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { position: 'right' },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.label + ': ' + context.raw + ' units sold';
                            }
                        }
                    }
                }
            }
        });
    });
</script>

<style>
    .analytics-container {
        display: flex;
        flex-direction: column;
        gap: 30px;
    }
    
    /* Summary Cards */
    .summary-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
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
    }
    
    .summary-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    }
    
    .summary-icon {
        width: 60px;
        height: 60px;
        background: #fef5e8;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
    }
    
    .summary-icon i {
        color: #d4a373;
        font-size: 28px;
    }
    
    .summary-info h3 {
        margin: 0 0 5px 0;
        font-size: 0.8rem;
        color: #64748b;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .summary-info p {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
    }
    
    /* Charts Section */
    .charts-section {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
        gap: 25px;
    }
    
    .chart-card {
        background: white;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }
    
    .chart-header {
        background: #f8fafc;
        padding: 15px 20px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .chart-header h3 {
        margin: 0;
        font-size: 1rem;
        font-weight: 600;
        color: #1e293b;
    }
    
    .chart-header h3 i {
        color: #d4a373;
        margin-right: 8px;
    }
    
    .chart-badge {
        background: #d4a373;
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 500;
    }
    
    .chart-body {
        padding: 20px;
    }
    
    canvas {
        max-height: 300px;
        width: 100% !important;
    }
    
    /* Data Table */
    .data-table-card {
        background: white;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        padding: 20px;
    }
    
    .data-table-card h3 {
        margin: 0 0 20px 0;
        font-size: 1rem;
        font-weight: 600;
        color: #1e293b;
      
        padding-left: 15px;
    }
    
    .data-table-card h3 i {
        color: #d4a373;
        margin-right: 8px;
    }
    
    .table-responsive {
        overflow-x: auto;
    }
    
    .analytics-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .analytics-table th,
    .analytics-table td {
        padding: 12px 15px;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
    }
    
    .analytics-table th {
        background: #f8fafc;
        font-weight: 600;
        color: #475569;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .analytics-table tbody tr:hover {
        background: #f8fafc;
    }
    
    .analytics-table .amount {
        font-weight: 600;
        color: #10b981;
    }
    
    .percentage-bar {
        position: relative;
        background: #e2e8f0;
        border-radius: 10px;
        height: 8px;
        width: 100%;
        overflow: hidden;
    }
    
    .percentage-fill {
        background: #d4a373;
        height: 100%;
        border-radius: 10px;
        transition: width 0.5s ease;
    }
    
    .percentage-text {
        position: absolute;
        right: 0;
        top: -18px;
        font-size: 0.7rem;
        color: #64748b;
    }
    
    @media (max-width: 768px) {
        .charts-section {
            grid-template-columns: 1fr;
        }
        
        .summary-cards {
            grid-template-columns: 1fr;
        }
    }
</style>

<?php require_once '../includes/footer.php'; ?>