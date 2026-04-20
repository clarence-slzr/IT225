<?php
require_once '../includes/auth.php';
if (!isCashier() && !isAdmin()) {
    header("Location: /lizas-bakeshop/dashboard.php");
    exit();
}
require_once '../includes/db.php';
require_once '../includes/header.php';

$message = '';
$error = '';

// Process refund
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['process_refund'])) {
    $order_id = $_POST['order_id'];
    $reason = $_POST['reason'];

    // Check if already refunded
    $check = $conn->prepare("SELECT * FROM refunds WHERE order_id = ?");
    $check->execute([$order_id]);
    if ($check->fetch()) {
        $error = "Order #$order_id has already been refunded!";
    } else {
        // Get order details
        $order = $conn->prepare("SELECT * FROM orders WHERE id = ? AND status = 'completed'");
        $order->execute([$order_id]);
        $orderData = $order->fetch();

        if ($orderData) {
            // Process refund
            $refund = $conn->prepare("INSERT INTO refunds (order_id, refund_amount, reason, refunded_by) VALUES (?, ?, ?, ?)");
            $refund->execute([$order_id, $orderData['total_amount'], $reason, $_SESSION['user_id']]);

            // Update order status to refunded
            $update = $conn->prepare("UPDATE orders SET status = 'refunded' WHERE id = ?");
            $update->execute([$order_id]);

            // Add back stock
            $items = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
            $items->execute([$order_id]);
            while ($item = $items->fetch()) {
                $stock = $conn->prepare("UPDATE products SET stock = stock + ? WHERE id = ?");
                $stock->execute([$item['quantity'], $item['product_id']]);
            }

            $message = "Refund processed successfully for Order #$order_id!";
        } else {
            $error = "Order not found or cannot be refunded.";
        }
    }
}

// Get refundable orders
$orders = $conn->prepare("
    SELECT o.* FROM orders o 
    LEFT JOIN refunds r ON o.id = r.order_id 
    WHERE o.status = 'completed' AND r.id IS NULL 
    ORDER BY o.id ASC 
    LIMIT 50
");
$orders->execute();
$refundableOrders = $orders->fetchAll();

// Get refund history
$refunds = $conn->prepare("
    SELECT r.*, o.customer_name 
    FROM refunds r 
    JOIN orders o ON r.order_id = o.id 
    ORDER BY r.refund_date ASC
    LIMIT 20
");
$refunds->execute();
$refundList = $refunds->fetchAll();
?>

<div class="refund-container">
    <!-- Refund Form Section -->
    <div class="refund-form-card">
        <h2><i class="fas fa-undo-alt"></i> Process Refund</h2>

        <?php if ($message): ?>
            <div class="success-message"><i class="fas fa-check-circle"></i> <?= $message ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="error-message"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div>
        <?php endif; ?>

        <form method="POST" class="refund-form">
            <div class="form-group">
                <label>Select Order to Refund:</label>
                <select name="order_id" required>
                    <option value="">Select Order</option>
                    <?php foreach ($refundableOrders as $o): ?>
                        <option value="<?= $o['id'] ?>">
                            <?= $o['id'] ?> - <?= htmlspecialchars(ucwords($o['customer_name'])) ?> - ₱<?= number_format($o['total_amount'], 2) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Reason for Refund:</label>
                <textarea name="reason" rows="3" required placeholder="Enter reason for refund."></textarea>
            </div>

            <button type="submit" name="process_refund" class="btn-refund">
                <i class="fas fa-exchange-alt"></i> Process Refund
            </button>
        </form>
    </div>

    <!-- Refund History Table -->
    <div class="refund-history-card">
        <h2><i class="fas fa-history"></i> Refund History</h2>

        <div class="table-responsive">
            <table class="refund-table">
                <thead>
                    <tr>
                        <th style="width: 10%; text-align: center;">Order<i class="fa-solid fa-hashtag"></i></th>
                        <th style="width: 20%; text-align: left;">Customer</th>
                        <th style="width: 12%; text-align: right;">Amount</th>
                        <th style="width: 28%; text-align: left;">Reason</th>
                        <th style="width: 18%; text-align: center;">Refund Date</th>
                        <th style="width: 12%; text-align: center;">Processed By</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($refundList) > 0): ?>
                        <?php foreach ($refundList as $r): ?>
                            <tr>
                                <td class="text-center"><strong><i class="fa-solid fa-hashtag"></i><?= $r['order_id'] ?></strong></td>

                                <td style="text-align: left;"><?= htmlspecialchars(ucwords($r['customer_name'])) ?></td>
                                <td class="amount" style="text-align: right;">₱<?= number_format($r['refund_amount'], 2) ?></td>
                                <td style="text-align: left;"><?= htmlspecialchars(ucwords($r['reason'])) ?></td>
                                <td style="text-align: center;"><?= date('M d, Y h:i A', strtotime($r['refund_date'])) ?></td>
                                <td style="text-align: center;"><?= $r['refunded_by'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr class="empty-row">
                            <td colspan="6" class="text-center">No refunds processed yet.<?php echo '?'; ?></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .refund-container {
        display: flex;
        flex-direction: column;
        gap: 30px;
    }

    /* ================= CARD ================= */
    .refund-form-card,
    .refund-history-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        padding: 25px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
        transition: all 0.25s ease;
    }

    .refund-form-card:hover,
    .refund-history-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
    }

    /* ================= HEADERS ================= */
    .refund-form-card h2,
    .refund-history-card h2 {
        margin-bottom: 20px;
        font-size: 1.25rem;
        font-weight: 600;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 8px;

        padding-left: 15px;
    }

    .refund-form-card h2 i,
    .refund-history-card h2 i {
        color: #d4a373;
    }

    /* ================= FORM ================= */
    .refund-form {
        max-width: 100%;
        margin: 0;
        padding: 0;
        background: none;
        box-shadow: none;
        border: none;
    }

    .refund-form .form-group {
        margin-bottom: 20px;
    }

    .refund-form label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #475569;
        font-size: 0.85rem;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .refund-form label i {
        color: #d4a373;
    }

    .refund-form select,
    .refund-form textarea {
        width: 100%;
        padding: 11px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        font-size: 0.9rem;
        transition: all 0.2s ease;
        box-sizing: border-box;
        background: #fff;
    }

    .refund-form select:focus,
    .refund-form textarea:focus {
        outline: none;
        border-color: #d4a373;
        box-shadow: 0 0 0 3px rgba(212, 163, 115, 0.1);
    }

    /* ================= BUTTON ================= */
    .btn-refund {
        background: #ef4444;
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        cursor: pointer;
        font-size: 0.9rem;
        font-weight: 600;
        width: 100%;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-refund:hover {
        background: #dc2626;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(239, 68, 68, 0.2);
    }

    /* ================= MESSAGES ================= */
    .success-message {
        background: #ecfdf5;
        color: #065f46;
        padding: 12px;
        border-radius: 10px;
        margin-bottom: 20px;
        border-left: 4px solid #10b981;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .success-message i {
        color: #10b981;
    }

    .error-message {
        background: #fef2f2;
        color: #991b1b;
        padding: 12px;
        border-radius: 10px;
        margin-bottom: 20px;
        border-left: 4px solid #ef4444;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .error-message i {
        color: #ef4444;
    }

    /* ================= TABLE ================= */
    .table-responsive {
        overflow-x: auto;
    }

    .refund-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.85rem;
    }

    .refund-table th,
    .refund-table td {
        padding: 12px 15px;
        border-bottom: 1px solid #e2e8f0;
        color: #475569;
        vertical-align: middle;
    }

    .refund-table th {
        background: #f8fafc;
        font-weight: 600;
        color: #475569;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 0.5px;
    }

    .refund-table tbody tr:hover {
        background: #f8fafc;
    }

    .refund-table .amount {
        font-weight: 600;
        color: #10b981;
    }

    /* ================= ALIGNMENT ================= */
    .text-center {
        text-align: center;
    }

    .text-right {
        text-align: right;
    }

    /* ================= EMPTY STATE ================= */
    .empty-row td {
        text-align: center !important;
        padding: 40px !important;
        color: #94a3b8;
    }

    /* ================= MOBILE ================= */
    @media (max-width: 768px) {
        .refund-container {
            gap: 20px;
        }

        .refund-form-card,
        .refund-history-card {
            padding: 18px;
        }

        .refund-table th,
        .refund-table td {
            padding: 8px 10px;
            font-size: 0.75rem;
        }
    }
</style>

<?php require_once '../includes/footer.php'; ?>