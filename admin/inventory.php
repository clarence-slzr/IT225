<?php
require_once '../includes/auth.php';
if (!isAdmin()) {
    header("Location: /lizas-bakeshop/dashboard.php");
    exit();
}
require_once '../includes/db.php';
require_once '../includes/header.php';

// Check if stock column exists, if not, add it
try {
    $conn->exec("ALTER TABLE products ADD COLUMN stock INT DEFAULT 0");
} catch (PDOException $e) {
    // Column already exists, ignore error
}

// Update stock
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_stock'])) {
    $id = $_POST['id'];
    $stock = (int)$_POST['stock'];
    $stmt = $conn->prepare("UPDATE products SET stock = ? WHERE id = ?");
    $stmt->execute([$stock, $id]);
    $success = "Stock updated successfully!";
}

$products = $conn->query("SELECT * FROM products ORDER BY id ASC")->fetchAll();
?>

<div class="inventory-container">
    <div class="page-header">
        <h2><i class="fas fa-boxes"></i> Inventory Management</h2>
    </div>

    <?php if (isset($success)): ?>
        <div class="success-message">
            <i class="fas fa-check-circle"></i> <?= $success ?>
        </div>
    <?php endif; ?>

    <!-- Stats Cards -->
    <div class="inventory-stats">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-box"></i></div>
            <div class="stat-info">
                <h3>Total Products</h3>
                <p><?= count($products) ?></p>
            </div>
        </div>
        <div class="stat-card warning">
            <div class="stat-icon"><i class="fas fa-exclamation-triangle"></i></div>
            <div class="stat-info">
                <h3>Low Stock</h3>
                <p><?= count(array_filter($products, function ($p) {
                        return $p['stock'] < 10 && $p['stock'] > 0;
                    })) ?></p>
            </div>
        </div>
        <div class="stat-card danger">
            <div class="stat-icon"><i class="fas fa-times-circle"></i></div>
            <div class="stat-info">
                <h3>Out of Stock</h3>
                <p><?= count(array_filter($products, function ($p) {
                        return $p['stock'] == 0;
                    })) ?></p>
            </div>
        </div>
    </div>

    <!-- Products Table -->
    <div class="data-card">
        <div class="card-header">
            <h3><i class="fas fa-table"></i> Products Inventory</h3>
            <span class="record-count"><?= count($products) ?> total products</span>
        </div>

        <div class="table-responsive">
            <table class="inventory-table">
                <thead>
                    <tr>
                        <th style="width: 5%; text-align: center;">ID</th>
                        <th style="width: 25%; text-align: left;">Product Name</th>
                        <th style="width: 15%; text-align: left;">Category</th>
                        <th style="width: 10%; text-align: center;">Price</th>
                        <th style="width: 12%; text-align: center;">Current Stock</th>
                        <th style="width: 12%; text-align: center;">Status</th>
                        <th style="width: 12%; text-align: center;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($products) > 0): ?>
                        <?php foreach ($products as $p): ?>
                            <tr>
                                <td style="text-align: center;"><?= $p['id'] ?></td>
                                <td style="text-align: left;"><?= htmlspecialchars($p['name']) ?></td>
                                <td style="text-align: left;"><?= htmlspecialchars($p['category']) ?></td>
                                <td style="text-align: center;">₱<?= number_format($p['price'], 2) ?></td>
                                <td style="text-align: center;">
                                    <span class="stock-badge <?= $p['stock'] <= 0 ? 'stock-out' : ($p['stock'] < 10 ? 'stock-low' : 'stock-good') ?>">
                                        <?= $p['stock'] ?> <?= $p['stock'] == 1 ? 'pc' : 'pcs' ?>
                                    </span>
                                </td>
                                <td style="text-align: center;">
                                    <?php if ($p['stock'] <= 0): ?>
                                        <span class="status-out">Out of Stock</span>
                                    <?php elseif ($p['stock'] < 10): ?>
                                        <span class="status-low">Low Stock</span>
                                    <?php else: ?>
                                        <span class="status-good">In Stock</span>
                                    <?php endif; ?>
                                <td style="text-align: center; white-space: nowrap;">
                                    <a href="/lizas-bakeshop/admin/edit-product.php?id=<?= $p['id'] ?>" class="btn-edit">Edit</a>
                                    <span class="action-separator">|</span>
                                    <a href="#" class="btn-update-link" onclick="return false;">Update</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr class="empty-row">
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="fas fa-inbox empty-icon"></i>
                                    <p>No products found</p>
                                    <small><a href="/lizas-bakeshop/admin/add-product.php">Add your first product</a></small>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .inventory-container {
        display: flex;
        flex-direction: column;
        gap: 25px;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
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

    .inventory-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
    }

    .stat-card {
        background: white;
        padding: 20px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        gap: 15px;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .stat-icon {
        width: 55px;
        height: 55px;
        background: #fef5e8;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .stat-icon i {
        color: #d4a373;
    }

    .stat-card.warning .stat-icon {
        background: #fffbeb;
    }

    .stat-card.warning .stat-icon i {
        color: #f59e0b;
    }

    .stat-card.danger .stat-icon {
        background: #fef2f2;
    }

    .stat-card.danger .stat-icon i {
        color: #ef4444;
    }

    .stat-info h3 {
        font-size: 0.7rem;
        color: #64748b;
        margin: 0 0 5px 0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stat-info p {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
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

    .inventory-table {
        width: 100%;
        border-collapse: collapse;
    }

    .inventory-table th,
    .inventory-table td {
        padding: 12px 15px;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
    }

    .inventory-table th {
        background: #ffffff;
        font-weight: 600;
        color: #475569;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .inventory-table tbody tr:hover {
        background: #f8fafc;
    }

    .amount {
        font-weight: 600;
        color: #10b981;
    }

    .stock-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 500;
    }

    .stock-good {
        background: #ecfdf5;
        color: #10b981;
    }

    .stock-low {
        background: #fffbeb;
        color: #f59e0b;
    }

    .stock-out {
        background: #fef2f2;
        color: #ef4444;
    }

    .status-out {
        color: #ef4444;
        font-weight: 500;
        font-size: 0.75rem;
    }

    .status-low {
        color: #f59e0b;
        font-weight: 500;
        font-size: 0.75rem;
    }

    .status-good {
        color: #10b981;
        font-weight: 500;
        font-size: 0.75rem;
    }

    .btn-edit {
        color: #d4a373;
        text-decoration: none;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .btn-edit:hover {
        color: #b88b5a;
        text-decoration: underline;
    }

    .btn-update-link {
        color: #10b981;
        text-decoration: none;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .btn-update-link:hover {
        color: #059669;
        text-decoration: underline;
    }

    .action-separator {
        color: #cbd5e1;
        margin: 0 5px;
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

    .empty-state small a {
        color: #d4a373;
        text-decoration: none;
    }

    .empty-state small a:hover {
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        .inventory-stats {
            grid-template-columns: 1fr;
        }

        .inventory-table th,
        .inventory-table td {
            padding: 8px 10px;
            font-size: 0.75rem;
        }
    }
</style>

<?php require_once '../includes/footer.php'; ?>