<?php
require_once '../includes/auth.php';
if (!isAdmin()) {
    header("Location: /lizas-bakeshop/dashboard.php");
    exit();
}
require_once '../includes/db.php';
require_once '../includes/header.php';

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$id]);
$order = $stmt->fetch();

if (!$order) {
    header("Location: /lizas-bakeshop/admin/orders.php");
    exit();
}

// Get order items
$stmt = $conn->prepare("
    SELECT oi.*, p.name 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?
");
$stmt->execute([$id]);
$items = $stmt->fetchAll();
?>

<div class="page-header">
    <h2><i class="fas fa-receipt"></i> Order Details #<?= $order['id'] ?></h2>
    <a href="/lizas-bakeshop/admin/orders.php" class="btn-back">
        <i class="fas fa-arrow-left"></i> Back to Orders
    </a>
</div>

<div class="order-info">
    <div class="info-card">
        <h3><i class="fas fa-user"></i> Customer Information</h3>
        <p><strong>Name:</strong> <?= htmlspecialchars(ucwords($order['customer_name'])) ?></p>
        <p><strong>Contact:</strong> <?= htmlspecialchars($order['contact_number']) ?></p>
        <p><strong>Order Type:</strong> <?= ucfirst($order['order_type']) ?></p>
        <?php if ($order['order_type'] == 'delivery'): ?>
            <p><strong>Delivery Address:</strong> <?= nl2br(htmlspecialchars($order['delivery_address'])) ?></p>
            <p><strong>Landmark:</strong> <?= htmlspecialchars($order['landmark']) ?></p>
        <?php endif; ?>
    </div>

    <div class="info-card">
        <h3><i class="fas fa-info-circle"></i> Order Information</h3>
        <p><strong>Order Date:</strong> <?= date('F j, Y g:i A', strtotime($order['order_date'])) ?></p>
        <p><strong>Status:</strong>
            <span class="status-badge status-<?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span>
        </p>
        <p><strong>Total Amount:</strong> <strong class="total">₱<?= number_format($order['total_amount'], 2) ?></strong></p>
    </div>
</div>

<h3><i class="fas fa-shopping-cart"></i> Order Items</h3>
<div class="table-responsive">
    <table class="items-table">
        <thead>
            <tr>
                <th style="text-align: left;">Product</th>
                <th style="text-align: center;">Quantity</th>
                <th style="text-align: right;">Price</th>
                <th style="text-align: right;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td style="text-align: left;"><?= htmlspecialchars($item['name']) ?></td>
                    <td style="text-align: center;"><?= $item['quantity'] ?></td>
                    <td style="text-align: right;">₱<?= number_format($item['subtotal'] / $item['quantity'], 2) ?></td>
                    <td style="text-align: right;">₱<?= number_format($item['subtotal'], 2) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr style="border-top: 2px solid #ddd;">
                <td colspan="3" style="text-align: right; padding: 12px 10px;">
                    <strong>Grand Total:</strong>
                </td>
                <td style="text-align: right; padding: 12px 10px;">
                    <strong>₱<?= number_format($order['total_amount'], 2) ?></strong>
                </td>
            </tr>
        </tfoot>
    </table>
</div>

<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
        gap: 15px;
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

    .btn-back {
        background: #f1f5f9;
        color: #475569;
        padding: 8px 20px;
        border-radius: 8px;
        text-decoration: none;
        border: 1px solid #e2e8f0;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-back:hover {
        background: #e2e8f0;
        transform: translateY(-1px);
    }

    .order-info {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 25px;
        margin-bottom: 30px;
    }

    .info-card {
        background: white;
        padding: 20px;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
    }

    .info-card h3 {
        margin-bottom: 15px;
        color: #1e293b;
        font-size: 1rem;
        font-weight: 600;
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 10px;
    }

    .info-card h3 i {
        color: #d4a373;
        margin-right: 8px;
    }

    .info-card p {
        margin-bottom: 10px;
        color: #475569;
        font-size: 0.9rem;
    }

    .info-card p strong {
        color: #1e293b;
        font-weight: 600;
        min-width: 120px;
        display: inline-block;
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

    .status-cancelled {
        background: #fef2f2;
        color: #ef4444;
    }

    .status-refunded {
        background: #fef2f2;
        color: #ef4444;
    }

    .total {
        color: #d4a373;
        font-size: 1.2rem;
    }

    h3 i {
        color: #d4a373;
        margin-right: 8px;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .items-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
    }

    .items-table th,
    .items-table td {
        padding: 12px 15px;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
    }

    .items-table th {
        background: #f8fafc;
        font-weight: 600;
        color: #475569;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .items-table tbody tr:hover {
        background: #f8fafc;
    }

    .items-table .amount {
        font-weight: 600;
        color: #10b981;
    }

    .grand-total {
        font-weight: 700;
        color: #d4a373;
        font-size: 1rem;
    }

    .text-center {
        text-align: center;
    }

    .text-right {
        text-align: right;
    }

    .text-left {
        text-align: left;
    }

    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            text-align: center;
        }

        .info-card p strong {
            min-width: 100px;
        }

        .items-table th,
        .items-table td {
            padding: 8px 10px;
            font-size: 0.75rem;
        }

    }
</style>

<?php require_once '../includes/footer.php'; ?>