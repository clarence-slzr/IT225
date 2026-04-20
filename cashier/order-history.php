<?php
require_once '../includes/auth.php';
if (!isCashier() && !isAdmin()) {
    header("Location: /lizas-bakeshop/dashboard.php");
    exit();
}
require_once '../includes/db.php';
require_once '../includes/header.php';

// Get orders with pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Get total count
$totalCount = $conn->query("SELECT COUNT(*) FROM orders WHERE processed_by = {$_SESSION['user_id']}")->fetchColumn();
$totalPages = ceil($totalCount / $limit);

// Get orders with pagination
$orders = $conn->query("
    SELECT * FROM orders 
    WHERE processed_by = {$_SESSION['user_id']} 
    ORDER BY id ASC
    LIMIT $limit OFFSET $offset
")->fetchAll();

// Get statistics
$totalSales = $conn->query("
    SELECT SUM(total_amount) FROM orders 
    WHERE processed_by = {$_SESSION['user_id']}
")->fetchColumn();

$totalOrders = $conn->query("
    SELECT COUNT(*) FROM orders 
    WHERE processed_by = {$_SESSION['user_id']}
")->fetchColumn();

$completedOrders = $conn->query("
    SELECT COUNT(*) FROM orders 
    WHERE processed_by = {$_SESSION['user_id']} AND status = 'completed'
")->fetchColumn();

$pendingOrders = $conn->query("
    SELECT COUNT(*) FROM orders 
    WHERE processed_by = {$_SESSION['user_id']} AND status = 'pending'
")->fetchColumn();

$avgOrderValue = $totalOrders > 0 ? $totalSales / $totalOrders : 0;
?>

<div class="order-history-container">
    <div class="page-header">
        <h2> My Order History</h2>
    </div>

    <div class="stats-row">
        <div class="stat-mini-card">
            <div class="stat-mini-icon"><i class="fas fa-peso-sign"></i></div>
            <div class="stat-mini-info">
                <span class="stat-mini-value">₱<?= number_format($totalSales ?: 0, 2) ?></span>
                <span class="stat-mini-label">Total Sales</span>
            </div>
        </div>

        <div class="stat-mini-card">
            <div class="stat-mini-icon"><i class="fas fa-box"></i></div>
            <div class="stat-mini-info">
                <span class="stat-mini-value"><?= $totalOrders ?></span>
                <span class="stat-mini-label">Total Orders</span>
            </div>
        </div>

        <div class="stat-mini-card">
            <div class="stat-mini-icon"><i class="fas fa-check-circle"></i></div>
            <div class="stat-mini-info">
                <span class="stat-mini-value"><?= $completedOrders ?></span>
                <span class="stat-mini-label">Completed</span>
            </div>
        </div>

        <div class="stat-mini-card">
            <div class="stat-mini-icon"><i class="fas fa-clock"></i></div>
            <div class="stat-mini-info">
                <span class="stat-mini-value"><?= $pendingOrders ?></span>
                <span class="stat-mini-label">Pending</span>
            </div>
        </div>

        <div class="stat-mini-card">
            <div class="stat-mini-icon"><i class="fas fa-chart-line"></i></div>
            <div class="stat-mini-info">
                <span class="stat-mini-value">₱<?= number_format($avgOrderValue, 2) ?></span>
                <span class="stat-mini-label">Average Order</span>
            </div>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="data-card">
        <div class="card-header">
            <h3>Order Transactions</h3>
            <span class="record-count"><?= $totalOrders ?> total orders</span>
        </div>

        <div class="table-responsive">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th style="text-align: center; width: 8%;">Order<i class="fa-solid fa-hashtag"></i></th>
                        <th style="text-align: left; width: 20%;">Customer</th>
                        <th style="text-align: left; width: 15%;">Total Amount</th>
                        <th style="text-align: center; width: 12%;">Order Type</th>
                        <th style="text-align: center; width: 12%;">Status</th>
                        <th style="text-align: left; width: 18%;">Date</th>
                        <th style="text-align: center; width: 15%;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($orders) > 0): ?>
                        <?php foreach ($orders as $o): ?>
                            <tr>
                                <td class="order-number " style="text-align: center;"><i class="fa-solid fa-hashtag"></i><?= $o['id'] ?></td>
                                <td class="customer-name" style="text-align: left;">
                                    <i class="fas fa-user customer-icon"></i>
                                    <?= htmlspecialchars(ucwords(strtolower($o['customer_name']))) ?>
                                </td>
                                <td class="amount" style="text-align: left;">₱<?= number_format($o['total_amount'], 2) ?></td>
                                <td class="order-type" style="text-align: center;">
                                    <span class="type-badge type-<?= $o['order_type'] ?>">
                                        <?= $o['order_type'] == 'pickup' ? 'Pick-up' : 'Delivery' ?>
                                    </span>
                                </td>
                                <td class="status-cell" style="text-align: center;">
                                    <span class="status-badge status-<?= $o['status'] ?>">
                                        <?= ucfirst($o['status']) ?>
                                    </span>
                                </td>
                                <td class="date-cell" style="text-align: left;">
                                    <?= date('M d, Y', strtotime($o['order_date'])) ?>
                                    <small><?= date('h:i A', strtotime($o['order_date'])) ?></small>
                                </td>
                                <td class="action-cell" style="text-align: center;">
                                    <a href="/lizas-bakeshop/admin/order-details.php?id=<?= $o['id'] ?>" class="btn-view">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr class="empty-row">
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="fas fa-inbox empty-icon"></i>
                                    <p>No orders found</p>
                                    <small>No orders have been processed yet</small>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <div class="pagination-info">
                    Showing <?= $offset + 1 ?> to <?= min($offset + $limit, $totalCount) ?> of <?= $totalCount ?> orders
                </div>
                <div class="pagination-links">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?= $page - 1 ?>" class="page-link"><i class="fas fa-chevron-left"></i> Previous</a>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <?php if ($i == $page): ?>
                            <span class="page-current"><?= $i ?></span>
                        <?php else: ?>
                            <a href="?page=<?= $i ?>" class="page-link"><?= $i ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($page < $totalPages): ?>
                        <a href="?page=<?= $page + 1 ?>" class="page-link">Next <i class="fas fa-chevron-right"></i></a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .order-history-container {
        display: flex;
        flex-direction: column;
        gap: 25px;
    }

    .page-header h2 {
        margin: 0;
        font-size: 1.5rem;
        color: #1e293b;
    }

    .page-header h2 i {
        color: #d4a373;
        margin-right: 8px;
    }

    .stats-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 15px;
    }

    .stat-mini-card {
        background: white;
        border-radius: 12px;
        padding: 15px;
        display: flex;
        align-items: center;
        gap: 12px;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }

    .stat-mini-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .stat-mini-icon {
        width: 45px;
        height: 45px;
        background: #fef5e8;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }

    .stat-mini-icon i {
        color: #d4a373;
    }

    .stat-mini-info {
        display: flex;
        flex-direction: column;
    }

    .stat-mini-value {
        font-size: 1.2rem;
        font-weight: 700;
        color: #1e293b;
    }

    .stat-mini-label {
        font-size: 0.7rem;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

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

    .orders-table {
        width: 100%;
        border-collapse: collapse;
    }

    .orders-table th,
    .orders-table td {
        padding: 12px 15px;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
    }

    .orders-table th {
        background: #ffffff;
        font-weight: 600;
        color: #475569;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .orders-table tbody tr:hover {
        background: #f8fafc;
    }

    .order-number {
        font-weight: 600;
        color: #d4a373;
    }

    .customer-name {
        font-weight: 500;
        color: #334155;
    }

    .customer-icon {
        margin-right: 6px;
        color: #64748b;
    }

    .amount {
        font-weight: 600;
        color: #10b981;
    }

    .type-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 500;
    }

    .type-pickup {
        background: #fef5e8;
        color: #d4a373;
    }

    .type-delivery {
        background: #f1f5f9;
        color: #475569;
    }

    .status-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 500;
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

    .date-cell {
        font-size: 0.8rem;
        display: flex;
        flex-direction: column;
    }

    .date-cell small {
        font-size: 0.65rem;
        color: #94a3b8;
    }

    .btn-view {
        background: #fef5e8;
        color: #d4a373;
        padding: 5px 12px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 0.7rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        border: 1px solid #e2e8f0;
        transition: all 0.2s ease;
    }

    .btn-view:hover {
        background: #d4a373;
        color: white;
        border-color: #d4a373;
    }

    .empty-row td {
        padding: 0 !important;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }

    .empty-icon {
        font-size: 48px;
        margin-bottom: 15px;
        opacity: 0.5;
        color: #94a3b8;
    }

    .empty-state p {
        margin: 0 0 5px 0;
        color: #94a3b8;
        font-size: 1rem;
    }

    .empty-state small {
        color: #cbd5e1;
        font-size: 0.8rem;
    }

    .pagination {
        padding: 15px 20px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        background: #f8fafc;
    }

    .pagination-info {
        font-size: 0.75rem;
        color: #94a3b8;
    }

    .pagination-links {
        display: flex;
        gap: 8px;
        align-items: center;
        flex-wrap: wrap;
    }

    .page-link {
        background: white;
        color: #d4a373;
        padding: 6px 12px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 0.75rem;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }

    .page-link:hover {
        background: #d4a373;
        color: white;
        border-color: #d4a373;
    }

    .page-current {
        background: #d4a373;
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .stats-row {
            grid-template-columns: 1fr 1fr;
        }

        .pagination {
            flex-direction: column;
            text-align: center;
        }

        .orders-table th,
        .orders-table td {
            padding: 8px 10px;
            font-size: 0.75rem;
        }
    }
</style>

<?php require_once '../includes/footer.php'; ?>