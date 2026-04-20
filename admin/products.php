<?php
require_once '../includes/auth.php';
if (!isAdmin()) {
    header("Location: /lizas-bakeshop/dashboard.php");
    exit();
}
require_once '../includes/db.php';
require_once '../includes/header.php';

// Handle search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
if ($search !== '') {
    $stmt = $conn->prepare("SELECT * FROM products WHERE name LIKE ? OR category LIKE ? OR id LIKE ? ORDER BY id ASC");
    $like = "%$search%";
    $stmt->execute([$like, $like, $like]);
    $products = $stmt->fetchAll();
} else {
    $products = $conn->query("SELECT * FROM products ORDER BY id ASC")->fetchAll();
}
?>

<div class="products-container">
    <div class="page-header">
        <h2><i class="fas fa-boxes"></i> Manage Products</h2>
        <a href="/lizas-bakeshop/admin/add-product.php" class="btn-add-product">
            <i class="fas fa-plus"></i> Add New Product
        </a>
    </div>

    <div class="data-card">
        <div class="card-header">
            <div class="header-left">
                <h3><i class="fas fa-table"></i> Products List</h3>
                <span class="record-count"><?= count($products) ?> total products</span>
            </div>
            
            <!-- Search Form - No JavaScript, pure HTML/CSS -->
           
        </div>

        <div class="table-responsive">
            <table class="products-table">
                <thead>
                    <tr>
                        <th style="width: 5%; text-align: center;">ID</th>
                        <th style="width: 30%; text-align: left;"> Product Name</th>
                        <th style="width: 12%; text-align: center;"> Price</th>
                        <th style="width: 18%; text-align: left;"> Category</th>
                        <th style="width: 10%; text-align: center;"> Available</th>
                        <th style="width: 25%; text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($products) > 0): ?>
                        <?php foreach ($products as $p): ?>
                            <tr>
                                <td style="text-align: center; padding: 12px 8px;"><?= $p['id'] ?></td>
                                <td style="text-align: left; padding: 12px 8px; font-weight: 500;"><?= htmlspecialchars($p['name']) ?></td>
                                <td style="text-align: center; padding: 12px 8px;">
                                    <span class="price-tag">₱<?= number_format($p['price'], 2) ?></span>
                                </td>
                                <td style="text-align: left; padding: 12px 8px;">
                                    <span class="category-badge"><?= htmlspecialchars($p['category']) ?></span>
                                </td>
                                <td style="text-align: center; padding: 12px 8px;">
                                    <span class="status-badge <?= $p['is_available'] ? 'status-available' : 'status-unavailable' ?>">
                                        <i class="fas <?= $p['is_available'] ? 'fa-check' : 'fa-times' ?>"></i>
                                        <?= $p['is_available'] ? 'Yes' : 'No' ?>
                                    </span>
                                </td>
                                <td style="text-align: center; padding: 12px 8px; white-space: nowrap;">
                                    <a href="/lizas-bakeshop/admin/edit-product.php?id=<?= $p['id'] ?>" class="btn-edit">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <span class="action-separator">|</span>
                                    <a href="/lizas-bakeshop/actions/products/delete.php?id=<?= $p['id'] ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this product?')">
                                        <i class="fas fa-trash-alt"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr class="empty-row">
                            <td colspan="6">
                                <div class="empty-state">
                                    <?php if ($search !== ''): ?>
                                        <i class="fas fa-search empty-icon"></i>
                                        <p>No products found matching "<strong><?= htmlspecialchars($search) ?></strong>"</p>
                                        <small><a href="?search=" class="clear-search-link">Clear search</a> to see all products</small>
                                    <?php else: ?>
                                        <i class="fas fa-inbox empty-icon"></i>
                                        <p>No products found</p>
                                        <small>Click "Add New Product" to get started</small>
                                    <?php endif; ?>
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
    .products-container {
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
        color: #5a3a2a;
    }

    .page-header h2 i {
        color: #d4a373;
        margin-right: 8px;
    }

    .btn-add-product {
        background: #d4a373;
        color: white;
        padding: 10px 24px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 500;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: none;
    }

    .btn-add-product:hover {
        background: #b88b5a;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(212, 163, 115, 0.3);
        text-decoration: none;
        color: white;
    }

    .data-card {
        background: white;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    }

    .card-header {
        background: #f8fafc;
        padding: 16px 20px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }
    
    .header-left {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .card-header h3 {
        margin: 0;
        font-size: 1rem;
        font-weight: 600;
        color: #5a3a2a;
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

    .products-table {
        width: 100%;
        border-collapse: collapse;
    }

    .products-table th,
    .products-table td {
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
        font-size: 0.85rem;
    }

    .products-table th {
        background: #ffffff;
        font-weight: 600;
        color: #475569;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 12px 8px;
    }
    
    .products-table th i {
        margin-right: 5px;
        font-size: 0.7rem;
        color: #d4a373;
    }

    .products-table tbody tr:hover {
        background: #f8fafc;
    }

    .price-tag {
        font-weight: 600;
        color: #5a3a2a;
    }
    
    .category-badge {
        background: #f1f5f9;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        color: #475569;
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
    
    .status-badge i {
        font-size: 0.65rem;
    }

    .status-available {
        background: #ecfdf5;
        color: #10b981;
    }

    .status-unavailable {
        background: #fef2f2;
        color: #ef4444;
    }

    .btn-edit {
        color: #d4a373;
        text-decoration: none;
        font-size: 0.75rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    
    .btn-edit i {
        font-size: 0.7rem;
    }

    .btn-edit:hover {
        color: #b88b5a;
        text-decoration: underline;
    }

    .btn-delete {
        color: #ef4444;
        text-decoration: none;
        font-size: 0.75rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    
    .btn-delete i {
        font-size: 0.7rem;
    }

    .btn-delete:hover {
        color: #dc2626;
        text-decoration: underline;
    }

    .action-separator {
        color: #cbd5e1;
        margin: 0 6px;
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
    
    .empty-state p strong {
        color: #5a3a2a;
    }

    .empty-state small {
        color: #cbd5e1;
        font-size: 0.8rem;
    }

    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            text-align: center;
        }
        
        .card-header {
            flex-direction: column;
            align-items: stretch;
        }
        
        .header-left {
            justify-content: space-between;
        }
        
        .search-wrapper {
            width: 100%;
        }
        
        .search-form {
            width: 100%;
        }

        .products-table th,
        .products-table td {
            padding: 8px 5px;
            font-size: 0.7rem;
        }
        
        .action-separator {
            margin: 0 3px;
        }
        
        .btn-edit,
        .btn-delete {
            font-size: 0.65rem;
        }
        
        .btn-edit i,
        .btn-delete i {
            font-size: 0.6rem;
        }
    }
</style>

<?php require_once '../includes/footer.php'; ?>