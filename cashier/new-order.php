<?php
// Check kung cashier o admin ang nag-aaccess (pareho silang pwedeng mag-new order)
require_once '../includes/auth.php';
if (!isCashier() && !isAdmin()) {
    header("Location: /lizas-bakeshop/dashboard.php");
    exit();
}
require_once '../includes/db.php';
require_once '../includes/header.php';

// Ipakita ang error message kung mayroon (galing sa place order process)
if (isset($_SESSION['error'])) {
    echo '<div class="error-msg"> ' . $_SESSION['error'] . '</div>';
    unset($_SESSION['error']);
}

// Search filter - hanapin ang produkto sa pangalan o category
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if (!empty($search)) {
    // May search term: hanapin ang products na tugma sa name o category
    $sql = "SELECT * FROM products WHERE is_available = 1 AND (name LIKE ? OR category LIKE ?) ORDER BY category, name";
    $stmt = $conn->prepare($sql);
    $searchTerm = "%$search%";
    $stmt->execute([$searchTerm, $searchTerm]);
    $products = $stmt->fetchAll();
} else {
    // Walang search: ipakita lahat ng available products
    $products = $conn->query("SELECT * FROM products WHERE is_available = 1 ORDER BY category, name")->fetchAll();
}
?>

<h2>New Order</h2>

<!-- Search form para mag-filter ng products -->
<form method="GET" action="" class="search-form">
    <div class="search-wrapper">
        <input type="text" name="search" placeholder=" Search product" value="<?= htmlspecialchars($search) ?>" class="search-input">
        <button type="submit" class="search-btn">Search</button>
        <?php if (!empty($search)): ?>
            <a href="new-order.php" class="clear-btn">Clear</a>
        <?php endif; ?>
    </div>
</form>

<!-- Ipakita kung ilang resulta ang nahanap -->
<?php if (!empty($search)): ?>
    <p class="search-result">Found <?= count($products) ?> result(s) for "<strong><?= htmlspecialchars($search) ?></strong>"</p>
<?php endif; ?>

<!-- Main order form - dito ipapasa ang order data -->
<form action="/lizas-bakeshop/actions/orders/place.php" method="POST">
    <div class="form-group">
        <label>Customer Name:</label>
        <input type="text" name="customer_name" required>
    </div>

    <div class="form-group">
        <label>Contact Number:</label>
        <!-- pattern="[0-9]{11}" - exactly 11 digits ang contact number -->
        <input type="tel" name="contact_number" placeholder=" " required pattern="[0-9]{11}" maxlength="11" title="Contact number must be exactly 11 digits">
    </div>

    <div class="form-group">
        <label>Order Type:</label>
        <select name="order_type" required>
            <option value="pick-up">Pick-up</option>
            <option value="delivery">Delivery</option>
        </select>
    </div>

    <div class="form-group">
        <label>Delivery Address:</label>
        <textarea name="delivery_address" rows="3"></textarea>
    </div>

    <div class="form-group">
        <label>Landmark (optional):</label>
        <input type="text" name="landmark" placeholder=" ">
    </div>

    <h3>Select Products</h3>
    <div class="products-list">
        <?php if (count($products) > 0): ?>
            <table class="order-table">
                <thead>
                    <th>Select</th>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td class="text-center">
                                <!-- Checkbox para piliin ang product -->
                                <input type="checkbox" name="products[<?= $product['id'] ?>][selected]" value="1">
                                <input type="hidden" name="products[<?= $product['id'] ?>][id]" value="<?= $product['id'] ?>">
                            <td><?= htmlspecialchars($product['name']) ?>
                            <td class="text-center">₱<?= number_format($product['price'], 2) ?>
                            <td class="text-center">
                                <!-- Quantity input - default 0 -->
                                <input type="number" name="products[<?= $product['id'] ?>][qty]" min="0" value="0" step="1" class="product-qty">
                            <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="total-row">
                        <td colspan="3" class="text-right"><strong>Total Amount:</strong>
                        <td class="text-center"><strong id="grand-total">₱0.00</strong>
                </tfoot>
            </table>
        <?php else: ?>
            <p class="no-products">No products available. Please add products first.</p>
        <?php endif; ?>
    </div>

    <button type="submit" class="btn-submit">Place Order</button>
</form>

<style>
    /* Styles - mostly visual design */
    .search-wrapper {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
        align-items: center;
    }

    .search-input {
        flex: 1;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 1rem;
    }

    .search-btn,
    .clear-btn {
        background: #e6b17e;
        color: #4a2a1a;
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
    }

    .search-btn:hover,
    .clear-btn:hover {
        background: #c49a6c;
        color: white;
    }

    .search-result {
        background: #fff7ef;
        padding: 10px;
        border-radius: 8px;
        margin-bottom: 20px;
        color: #c49a6c;
    }

    .text-center {
        text-align: center;
    }

    .text-right {
        text-align: right;
    }

    .order-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    .order-table th,
    .order-table td {
        padding: 12px;
        border-bottom: 1px solid #eee;
    }

    .order-table th {
        background: #e6b17e;
        color: #4a2a1a;
        text-align: center;
    }

    .product-qty {
        width: 80px;
        padding: 8px;
        text-align: center;
    }

    .total-row {
        background: #f5e2cd;
        font-size: 1.1rem;
    }

    .btn-submit {
        background: #e6b17e;
        color: #4a2a1a;
        padding: 12px 30px;
        font-size: 1rem;
        margin-top: 20px;
        border: none;
        border-radius: 40px;
        cursor: pointer;
    }

    .btn-submit:hover {
        background: #c49a6c;
        color: white;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #c49a6c;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 8px;
    }

    textarea {
        resize: vertical;
    }

    .no-products {
        text-align: center;
        padding: 40px;
        color: #999;
    }

    .error-msg {
        background: #f8d7da;
        color: #721c24;
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 20px;
    }
</style>

<?php require_once '../includes/footer.php'; ?>