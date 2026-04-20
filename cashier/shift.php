<?php
require_once '../includes/auth.php';
if (!isCashier() && !isAdmin()) {
    header("Location: /lizas-bakeshop/dashboard.php");
    exit();
}
require_once '../includes/db.php';
require_once '../includes/header.php';

// Check if there's an active shift
$activeShift = $conn->prepare("SELECT * FROM cashier_shifts WHERE user_id = ? AND status = 'active'");
$activeShift->execute([$_SESSION['user_id']]);
$activeShift = $activeShift->fetch();

// Start shift
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['start_shift'])) {
    $starting_cash = $_POST['starting_cash'];
    $stmt = $conn->prepare("INSERT INTO cashier_shifts (user_id, shift_start, starting_cash, status) VALUES (?, NOW(), ?, 'active')");
    $stmt->execute([$_SESSION['user_id'], $starting_cash]);
    header("Location: shift.php");
    exit();
}

// End shift
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['end_shift'])) {
    // Get total sales for this shift
    $sales = $conn->prepare("SELECT SUM(total_amount) as total FROM orders WHERE processed_by = ? AND DATE(order_date) = CURDATE()");
    $sales->execute([$_SESSION['user_id']]);
    $total_sales = $sales->fetchColumn() ?: 0;

    $stmt = $conn->prepare("UPDATE cashier_shifts SET shift_end = NOW(), ending_cash = ?, total_sales = ?, status = 'closed' WHERE id = ?");
    $stmt->execute([$_POST['ending_cash'], $total_sales, $activeShift['id']]);
    header("Location: shift.php");
    exit();
}

// Get shift history
$history = $conn->prepare("SELECT * FROM cashier_shifts WHERE user_id = ? ORDER BY shift_start DESC LIMIT 10");
$history->execute([$_SESSION['user_id']]);
$shifts = $history->fetchAll();

// Get shift statistics
$totalShifts = count($shifts);
$totalSalesAll = array_sum(array_column($shifts, 'total_sales'));
$avgSalesPerShift = $totalShifts > 0 ? $totalSalesAll / $totalShifts : 0;
?>

<div class="shift-container">
    <!-- Shift Management Card -->
    <div class="shift-card">
        <div class="card-header">
            <h2><i class="fas fa-user-clock"></i> Cashier Shift Management</h2>
            <span class="shift-badge <?= $activeShift ? 'active' : 'inactive' ?>">
                <i class="fas <?= $activeShift ? 'fa-play-circle' : 'fa-stop-circle' ?>"></i>
                <?= $activeShift ? 'Shift Active' : 'No Active Shift' ?>
            </span>
        </div>

        <?php if (!$activeShift): ?>
            <!-- Start Shift Form -->
            <div class="shift-form-container">
                <div class="form-icon"><i class="fas fa-play"></i></div>
                <h3>Start New Shift</h3>
                <form method="POST" class="shift-form">
                    <div class="form-group">
                        <label><i class="fas fa-coins"></i> Starting Cash (Float)</label>
                        <input type="number" name="starting_cash" step="0.01" required placeholder="0.00" class="shift-input" autofocus>
                    </div>
                    <button type="submit" name="start_shift" class="btn-start">
                        <i class="fas fa-play"></i> Start Shift
                    </button>
                </form>
            </div>
        <?php else: ?>
            <!-- Active Shift Information -->
            <div class="active-shift-container">
                <div class="active-shift-header">
                    <div class="pulse-dot"></div>
                    <h3><i class="fas fa-play-circle"></i> Active Shift in Progress</h3>
                </div>

                <div class="shift-stats-grid">
                    <div class="shift-stat">
                        <span class="stat-label"><i class="fas fa-calendar-alt"></i> Started:</span>
                        <span class="stat-value"><?= date('M d, Y h:i A', strtotime($activeShift['shift_start'])) ?></span>
                    </div>
                    <div class="shift-stat">
                        <span class="stat-label"><i class="fas fa-coins"></i> Starting Cash:</span>
                        <span class="stat-value">₱<?= number_format($activeShift['starting_cash'], 2) ?></span>
                    </div>
                    <?php
                    $todaySales = $conn->prepare("SELECT SUM(total_amount) as total FROM orders WHERE processed_by = ? AND DATE(order_date) = CURDATE()");
                    $todaySales->execute([$_SESSION['user_id']]);
                    $total = $todaySales->fetchColumn() ?: 0;
                    ?>
                    <div class="shift-stat">
                        <span class="stat-label"><i class="fas fa-chart-line"></i> Today's Sales:</span>
                        <span class="stat-value highlight">₱<?= number_format($total, 2) ?></span>
                    </div>
                    <div class="shift-stat">
                        <span class="stat-label"><i class="fas fa-calculator"></i> Expected Cash:</span>
                        <span class="stat-value">₱<?= number_format($activeShift['starting_cash'] + $total, 2) ?></span>
                    </div>
                </div>

                <form method="POST" class="end-shift-form">
                    <div class="form-group">
                        <label><i class="fas fa-money-bill-wave"></i> Actual Ending Cash</label>
                        <input type="number" name="ending_cash" step="0.01" required placeholder="Enter actual cash count" class="shift-input">
                    </div>
                    <button type="submit" name="end_shift" class="btn-end" onclick="return confirm('Make sure all transactions are completed and cash is counted correctly.')">
                        <i class="fas fa-lock"></i> End Shift
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <!-- Shift History Card -->
    <div class="shift-history-card">
        <div class="card-header">
            <h3><i class="fas fa-history"></i> Shift History</h3>
            <span class="record-count"><i class="fas fa-chart-simple"></i> <?= $totalShifts ?> shifts</span>
        </div>

        <?php if (count($shifts) > 0): ?>
            <div class="table-responsive">
                <table class="history-table">
                    <thead>
                        <tr>
                            <th style="width: 20%;">Date</th>
                            <th style="width: 15%; text-align: right;">Start Cash</th>
                            <th style="width: 15%; text-align: right;">Sales</th>
                            <th style="width: 15%; text-align: right;">End Cash</th>
                            <th style="width: 15%; text-align: right;">Variance</th>
                            <th style="width: 20%; text-align: center;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($shifts as $s):
                            $variance = $s['ending_cash'] - ($s['starting_cash'] + $s['total_sales']);
                        ?>
                            <tr>
                                <td class="date-cell"><i class="fas fa-calendar-day"></i> <?= date('M d, Y', strtotime($s['shift_start'])) ?></td>
                                <td class="amount" style="text-align: right;">₱<?= number_format($s['starting_cash'], 2) ?></td>
                                <td class="amount" style="text-align: right;">₱<?= number_format($s['total_sales'], 2) ?></td>
                                <td class="amount" style="text-align: right;">₱<?= number_format($s['ending_cash'], 2) ?></td>
                                <td class="variance <?= $variance >= 0 ? 'positive' : 'negative' ?>" style="text-align: right;">
                                    <?= $variance >= 0 ? '+' : '' ?>₱<?= number_format($variance, 2) ?>
                                </td>
                                <td class="status-cell" style="text-align: center;">
                                    <span class="status-badge status-<?= $s['status'] ?>">
                                        <i class="fas <?= $s['status'] == 'active' ? 'fa-play-circle' : 'fa-check-circle' ?>"></i>
                                        <?= ucfirst($s['status']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="footer-row">
                            <th>Summary</th>
                            <th style="text-align: right;">₱<?= number_format(array_sum(array_column($shifts, 'starting_cash')), 2) ?></th>
                            <th style="text-align: right;">₱<?= number_format($totalSalesAll, 2) ?></th>
                            <th style="text-align: right;">₱<?= number_format(array_sum(array_column($shifts, 'ending_cash')), 2) ?></th>
                            <th style="text-align: right;">₱<?= number_format(array_sum(array_column($shifts, 'ending_cash')) - (array_sum(array_column($shifts, 'starting_cash')) + $totalSalesAll), 2) ?></th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Quick Stats -->
            <div class="history-stats">
                <div class="stat-item">
                    <span class="stat-label"><i class="fas fa-chart-simple"></i> Total Shifts:</span>
                    <span class="stat-number"><?= $totalShifts ?></span>
                </div>
                <div class="stat-item">
                    <span class="stat-label"><i class="fas fa-money-bill-wave"></i> Total Sales:</span>
                    <span class="stat-number">₱<?= number_format($totalSalesAll, 2) ?></span>
                </div>
                <div class="stat-item">
                    <span class="stat-label"><i class="fas fa-chart-line"></i> Avg per Shift:</span>
                    <span class="stat-number">₱<?= number_format($avgSalesPerShift, 2) ?></span>
                </div>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon"><i class="fas fa-inbox"></i></div>
                <p>No shift history yet</p>
                <small>Start your first shift to see records here</small>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .shift-container {
        display: grid;
        grid-template-columns: 1fr 1.5fr;
        gap: 30px;
    }

    /* Shift Card */
    .shift-card {
        background: white;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }

    .shift-card .card-header {
        background: #f8fafc;
        padding: 20px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .shift-card .card-header h2 {
        margin: 0;
        font-size: 1.1rem;
        font-weight: 600;
        color: #1e293b;
        border: none;
        padding: 0;
    }

    .shift-card .card-header h2 i {
        color: #d4a373;
        margin-right: 8px;
    }

    .shift-badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 500;
    }

    .shift-badge.active {
        background: #ecfdf5;
        color: #10b981;
    }

    .shift-badge.inactive {
        background: #fef2f2;
        color: #ef4444;
    }

    .shift-badge i {
        margin-right: 4px;
    }

    /* Start Shift Form */
    .shift-form-container {
        padding: 25px;
        text-align: center;
    }

    .form-icon {
        font-size: 48px;
        margin-bottom: 15px;
        color: #d4a373;
    }

    .shift-form-container h3 {
        margin: 0 0 20px 0;
        color: #1e293b;
    }

    .shift-form {
        max-width: 100%;
        margin: 0;
        padding: 0;
        background: none;
        box-shadow: none;
        border: none;
    }

    .shift-form .form-group {
        margin-bottom: 20px;
        text-align: left;
    }

    .shift-form label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #475569;
    }

    .shift-form label i {
        color: #d4a373;
        margin-right: 6px;
    }

    .shift-input {
        width: 100%;
        padding: 12px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .shift-input:focus {
        outline: none;
        border-color: #d4a373;
        box-shadow: 0 0 0 3px rgba(212, 163, 115, 0.1);
    }

    .btn-start {
        background: #d4a373;
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        cursor: pointer;
        font-size: 1rem;
        font-weight: 500;
        width: 100%;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-start:hover {
        background: #b88b5a;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(212, 163, 115, 0.3);
    }

    /* Active Shift */
    .active-shift-container {
        padding: 25px;
    }

    .active-shift-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
    }

    .pulse-dot {
        width: 12px;
        height: 12px;
        background: #10b981;
        border-radius: 50%;
        animation: pulse 1.5s infinite;
    }

    @keyframes pulse {
        0% {
            transform: scale(1);
            opacity: 1;
        }

        50% {
            transform: scale(1.5);
            opacity: 0.5;
        }

        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    .active-shift-header h3 {
        margin: 0;
        color: #10b981;
    }

    .active-shift-header h3 i {
        margin-right: 6px;
    }

    .shift-stats-grid {
        background: #f8fafc;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 20px;
    }

    .shift-stat {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #e2e8f0;
    }

    .shift-stat:last-child {
        border-bottom: none;
    }

    .stat-label {
        font-weight: 500;
        color: #64748b;
    }

    .stat-label i {
        color: #d4a373;
        margin-right: 6px;
    }

    .stat-value {
        font-weight: 600;
        color: #1e293b;
    }

    .stat-value.highlight {
        color: #d4a373;
        font-size: 1.1rem;
    }

    .end-shift-form {
        margin-top: 20px;
    }

    .btn-end {
        background: #ef4444;
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        cursor: pointer;
        font-size: 1rem;
        font-weight: 500;
        width: 100%;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-end:hover {
        background: #dc2626;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }

    /* Shift History Card */
    .shift-history-card {
        background: white;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }

    .shift-history-card .card-header {
        background: #f8fafc;
        padding: 15px 20px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .shift-history-card .card-header h3 {
        margin: 0;
        font-size: 1rem;
        font-weight: 600;
        color: #1e293b;
    }

    .shift-history-card .card-header h3 i {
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

    .record-count i {
        margin-right: 4px;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .history-table {
        width: 100%;
        border-collapse: collapse;
    }

    .history-table th,
    .history-table td {
        padding: 12px 15px;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
    }

    .history-table th {
        background: #ffffff;
        font-weight: 600;
        color: #475569;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .history-table tbody tr:hover {
        background: #f8fafc;
    }

    .date-cell {
        font-weight: 500;
        color: #1e293b;
        font-size: 0.7rem;
        white-space: nowrap;
    }

    .date-cell i {
        color: #64748b;
        margin-right: 4px;
        font-size: 0.6rem;
    }

    .amount {
        text-align: right;
        font-weight: 500;
        color: #10b981;
    }

    .variance {
        text-align: right;
        font-weight: 600;
    }

    .variance.positive {
        color: #10b981;
    }

    .variance.negative {
        color: #ef4444;
    }

    .status-cell {
        text-align: center;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 500;
    }

    .status-active {
        background: #ecfdf5;
        color: #10b981;
    }

    .status-closed {
        background: #f1f5f9;
        color: #475569;
    }

    .footer-row {
        background: #f8fafc;
        font-weight: 600;
    }

    .footer-row th,
    .footer-row td {
        border-top: 2px solid #e2e8f0;
        color: #1e293b;
    }

    .history-stats {
        display: flex;
        justify-content: space-around;
        padding: 15px 20px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
    }

    .stat-item {
        text-align: center;
    }

    .stat-item .stat-label {
        display: block;
        font-size: 0.7rem;
        color: #64748b;
        margin-bottom: 5px;
    }

    .stat-item .stat-label i {
        margin-right: 4px;
    }

    .stat-item .stat-number {
        font-size: 1rem;
        font-weight: 600;
        color: #1e293b;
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
    }

    .empty-state small {
        color: #cbd5e1;
    }

    @media (max-width: 768px) {
        .shift-container {
            grid-template-columns: 1fr;
        }
    }
</style>

<?php require_once '../includes/footer.php'; ?>