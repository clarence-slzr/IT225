<?php
// Check kung cashier o admin ang nag-aaccess
require_once '../includes/auth.php';
if (!isCashier() && !isAdmin()) {
    header("Location: /lizas-bakeshop/dashboard.php");
    exit();
}
require_once '../includes/db.php';
require_once '../includes/header.php';

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';

// Build query with filter
$where_clause = "";
if ($status_filter != 'all') {
    $where_clause = "WHERE status = '$status_filter'";
}

// Get total count
$totalCount = $conn->query("SELECT COUNT(*) FROM orders $where_clause")->fetchColumn();
$totalPages = ceil($totalCount / $limit);

// Get orders with pagination and filter
$orders = $conn->query("
    SELECT * FROM orders 
    $where_clause
    ORDER BY id DESC
    LIMIT $limit OFFSET $offset
")->fetchAll();

// Get statistics
$totalOrders = $conn->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$pendingOrders = $conn->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
$completedOrders = $conn->query("SELECT COUNT(*) FROM orders WHERE status = 'completed'")->fetchColumn();
$totalRevenue = $conn->query("SELECT SUM(total_amount) FROM orders WHERE status = 'completed'")->fetchColumn();
?>

<div class="orders-container">
    <!-- Page Header -->
    <div class="page-header">
        <h2><i class="fas fa-shopping-cart"></i> Orders Management</h2>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-row">
        <div class="stat-mini-card">
            <div class="stat-mini-icon"><i class="fas fa-box"></i></div>
            <div class="stat-mini-info">
                <span class="stat-mini-value"><?= $totalOrders ?></span>
                <span class="stat-mini-label">Total Orders</span>
            </div>
        </div>
        <div class="stat-mini-card warning">
            <div class="stat-mini-icon"><i class="fas fa-hourglass-half"></i></div>
            <div class="stat-mini-info">
                <span class="stat-mini-value"><?= $pendingOrders ?></span>
                <span class="stat-mini-label">Pending</span>
            </div>
        </div>
        <div class="stat-mini-card success">
            <div class="stat-mini-icon"><i class="fas fa-check-circle"></i></div>
            <div class="stat-mini-info">
                <span class="stat-mini-value"><?= $completedOrders ?></span>
                <span class="stat-mini-label">Completed</span>
            </div>
        </div>
        <div class="stat-mini-card">
            <div class="stat-mini-icon"><i class="fas fa-money-bill-wave"></i></div>
            <div class="stat-mini-info">
                <span class="stat-mini-value">₱<?= number_format($totalRevenue ?: 0, 2) ?></span>
                <span class="stat-mini-label">Total Revenue</span>
            </div>
        </div>
    </div>

    <!-- Success Message -->
    <?php if (isset($_GET['success'])): ?>
        <div class="success-message">
            <i class="fas fa-check-circle"></i> Order marked as completed successfully!
        </div>
    <?php endif; ?>

    <!-- Filter Tabs -->
    <div class="filter-tabs">
        <a href="?status=all" class="filter-tab <?= $status_filter == 'all' ? 'active' : '' ?>">
            <i class="fas fa-list"></i> All Orders
            <span class="count"><?= $totalOrders ?></span>
        </a>
        <a href="?status=pending" class="filter-tab <?= $status_filter == 'pending' ? 'active' : '' ?>">
            <i class="fas fa-hourglass-half"></i> Pending
            <span class="count"><?= $pendingOrders ?></span>
        </a>
        <a href="?status=completed" class="filter-tab <?= $status_filter == 'completed' ? 'active' : '' ?>">
            <i class="fas fa-check-circle"></i> Completed
            <span class="count"><?= $completedOrders ?></span>
        </a>
    </div>

    <!-- Orders Table -->
    <div class="data-card">
        <div class="card-header">
            <h3><i class="fas fa-table"></i> Order Transactions</h3>
            <span class="record-count"><?= $totalCount ?> orders found</span>
        </div>

        <div class="table-responsive">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th style="text-align: center; width: 10%;">Order <i class="fa-solid fa-hashtag"></i></th>
                        <th style="text-align: left; width: 20%;">Customer</th>
                        <th style="text-align: left; width: 15%;">Total Amount</th>
                        <th style="text-align: center; width: 12%;">Order Type</th>
                        <th style="text-align: center; width: 12%;">Status</th>
                        <th style="text-align: center; width: 18%;">Date</th>
                        <th style="text-align: center; width: 13%;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($orders) > 0): ?>
                        <?php foreach ($orders as $o): ?>
                            <tr>
                                <td class="order-number"><i class="fa-solid fa-hashtag"></i><?= $o['id'] ?></td>
                                <td class="customer-name">
                                    <i class="fas fa-user customer-icon"></i>
                                    <?= htmlspecialchars(ucwords(strtolower($o['customer_name']))) ?>
                                </td>
                                <td class="amount" style="text-align: left;">₱<?= number_format($o['total_amount'], 2) ?></td>
                                <td class="order-type">
                                    <span class="type-badge type-<?= $o['order_type'] ?>">
                                        <?php if ($o['order_type'] == 'pickup'): ?>
                                            <i class="fas fa-store"></i> Pick-up
                                        <?php else: ?>
                                            <i class="fas fa-truck"></i> Delivery
                                        <?php endif; ?>
                                    </span>
                                </td>
                                <td class="status-cell">
                                    <span class="status-badge status-<?= $o['status'] ?>">
                                        <?php if ($o['status'] == 'pending'): ?>
                                            <i class="fas fa-clock"></i> Pending
                                        <?php elseif ($o['status'] == 'completed'): ?>
                                            <i class="fas fa-check-circle"></i> Completed
                                        <?php else: ?>
                                            <?= ucfirst($o['status']) ?>
                                        <?php endif; ?>
                                    </span>
                                </td>
                                <td class="date-cell" style="text-align: center;">
                                    <?= date('M d, Y', strtotime($o['order_date'])) ?>
                                    <small><?= date('h:i A', strtotime($o['order_date'])) ?></small>
                                </td>
                                <td class="action-cell" style="text-align: center; white-space: nowrap;">
                                    <?php if ($o['status'] == 'pending'): ?>
                                        <a href="/lizas-bakeshop/actions/orders/update-status.php?id=<?= $o['id'] ?>&status=completed"
                                            class="btn-complete"
                                            onclick="return confirm('Mark order #<?= $o['id'] ?> as completed?')">
                                            <i class="fas fa-check"></i> Complete
                                        </a>
                                    <?php else: ?>
                                        <span class="completed-badge">
                                            <i class="fas fa-check-circle"></i> Completed
                                        </span>
                                    <?php endif; ?>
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
                                    <small>Orders will appear here when customers place them</small>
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
                        <a href="?page=<?= $page - 1 ?>&status=<?= $status_filter ?>" class="page-link">
                            <i class="fas fa-chevron-left"></i> Previous
                        </a>
                    <?php endif; ?>

                    <?php
                    $start_page = max(1, $page - 2);
                    $end_page = min($totalPages, $page + 2);
                    for ($i = $start_page; $i <= $end_page; $i++):
                    ?>
                        <?php if ($i == $page): ?>
                            <span class="page-current"><?= $i ?></span>
                        <?php else: ?>
                            <a href="?page=<?= $i ?>&status=<?= $status_filter ?>" class="page-link"><?= $i ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($page < $totalPages): ?>
                        <a href="?page=<?= $page + 1 ?>&status=<?= $status_filter ?>" class="page-link">
                            Next <i class="fas fa-chevron-right"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .orders-container {
        display: flex;
        flex-direction: column;
        gap: 25px;
    }

    .page-header h2 {
        margin: 0;
        border: none;
        padding: 0;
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

    .stat-mini-card.warning .stat-mini-value {
        color: #f59e0b;
    }

    .stat-mini-card.warning .stat-mini-icon {
        background: #fffbeb;
    }

    .stat-mini-card.warning .stat-mini-icon i {
        color: #f59e0b;
    }

    .stat-mini-card.success .stat-mini-value {
        color: #10b981;
    }

    .stat-mini-card.success .stat-mini-icon {
        background: #ecfdf5;
    }

    .stat-mini-card.success .stat-mini-icon i {
        color: #10b981;
    }

    .success-message {
        background: #ecfdf5;
        color: #065f46;
        padding: 12px 16px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
        border-left: 4px solid #10b981;
    }

    .success-message i {
        color: #10b981;
    }

    .filter-tabs {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .filter-tab {
        background: white;
        color: #475569;
        padding: 8px 20px;
        border-radius: 40px;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 500;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .filter-tab:hover {
        background: #f8fafc;
        border-color: #d4a373;
        color: #d4a373;
    }

    .filter-tab.active {
        background: #d4a373;
        color: white;
        border-color: #d4a373;
    }

    .filter-tab .count {
        background: #f1f5f9;
        color: #475569;
        padding: 2px 8px;
        border-radius: 20px;
        font-size: 0.7rem;
    }

    .filter-tab.active .count {
        background: rgba(255, 255, 255, 0.3);
        color: white;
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
        flex-wrap: wrap;
        gap: 10px;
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
        font-weight: 700;
        color: #d4a373;
        font-size: 0.9rem;
        text-align: center;
    }

    .customer-name {
        font-weight: 500;
        color: #334155;
        text-align: left;
    }

    .customer-icon {
        margin-right: 6px;
        color: #64748b;
    }

    .amount {
        font-weight: 600;
        color: #10b981;
        text-align: left;
    }

    .order-type {
        text-align: center;
    }

    .type-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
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

    .status-cell {
        text-align: center;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 500;
        min-width: 95px;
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
        text-align: center;
        align-items: center;
    }

    .date-cell small {
        font-size: 0.65rem;
        color: #94a3b8;
    }

    .action-cell {
        text-align: center;
        white-space: nowrap;
    }

    .btn-complete {
        background: #10b981;
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 0.7rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: all 0.2s ease;
        margin-right: 5px;
        border: none;
        cursor: pointer;
    }

    .btn-complete:hover {
        background: #059669;
        transform: translateY(-1px);
    }

    .completed-badge {
        background: #ecfdf5;
        color: #10b981;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.7rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        margin-right: 5px;
    }

    .btn-view {
        background: #fef5e8;
        color: #d4a373;
        padding: 6px 12px;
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

        .action-cell {
            white-space: normal;
        }

        .btn-complete,
        .completed-badge,
        .btn-view {
            margin-bottom: 5px;
        }
    }
</style>

<?php require_once '../includes/footer.php'; ?>