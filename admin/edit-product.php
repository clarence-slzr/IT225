<?php
require_once '../includes/auth.php';
if (!isAdmin()) {
    header("Location: /lizas-bakeshop/dashboard.php");
    exit();
}
require_once '../includes/db.php';
require_once '../includes/header.php';

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header("Location: /lizas-bakeshop/admin/products.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $is_available = isset($_POST['is_available']) ? 1 : 0;

    $update = $conn->prepare("UPDATE products SET name = ?, price = ?, category = ?, is_available = ? WHERE id = ?");
    $update->execute([$name, $price, $category, $is_available, $id]);

    header("Location: /lizas-bakeshop/admin/products.php?success=updated");
    exit();
}
?>


<form action="" method="POST">
    <div class="form-group">
        <label>Product Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
    </div>

    <div class="form-group">
        <label>Price:</label>
        <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" required>
    </div>

    <div class="form-group">
        <label>Category:</label>
        <input type="text" name="category" value="<?= htmlspecialchars($product['category']) ?>" required>
    </div>

    <div class="form-group checkbox-group">
        <label>
            <input type="checkbox" name="is_available" value="1" <?= $product['is_available'] ? 'checked' : '' ?>> Available
        </label>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn-update">Update Product</button>
        <button type="button" class="btn-cancel" onclick="window.location.href='/lizas-bakeshop/admin/products.php'">Cancel</button>
    </div>
</form>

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
        border: none;
        padding: 0;
        color: #1e293b;
    }

    .btn-back {
        background: #f1f5f9;
        color: #475569;
        padding: 8px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 0.85rem;
        transition: all 0.2s ease;
        border: 1px solid #e2e8f0;
    }

    .btn-back:hover {
        background: #e2e8f0;
        transform: translateY(-1px);
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #475569;
        font-size: 0.85rem;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 10px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        box-sizing: border-box;
    }

    .form-group input:focus,
    .form-group select:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .checkbox-group label {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
    }

    .checkbox-group input {
        width: auto;
        margin: 0;
    }

    .form-actions {
        display: flex;
        gap: 15px;
        margin-top: 25px;
    }

    .btn-update,
    .btn-cancel {
        display: inline-block;
        width: 140px;
        text-align: center;
        padding: 10px 0;
        font-size: 0.85rem;
        font-weight: 500;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-sizing: border-box;
        text-decoration: none;
        border: none;
    }

    .btn-update {
        background: #3b82f6;
        color: white;
    }

    .btn-update:hover {
        background: #2563eb;
        transform: translateY(-2px);
    }

    .btn-cancel {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
    }

    .btn-cancel:hover {
        background: #e2e8f0;
        transform: translateY(-2px);
    }
</style>

<?php require_once '../includes/footer.php'; ?>