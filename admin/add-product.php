<?php
require_once '../includes/auth.php';
if (!isAdmin()) {
    header("Location: /lizas-bakeshop/dashboard.php");
    exit();
}
require_once '../includes/header.php';
?>

<div class="page-header">
    <h2> Add New Product</h2>
</div>

<form action="/lizas-bakeshop/actions/products/add.php" method="POST">
    <div class="form-group">
        <label> Product Name:</label>
        <input type="text" name="name" required placeholder="Enter product name">
    </div>

    <div class="form-group">
        <label> Price:</label>
        <input type="number" step="0.01" name="price" required placeholder="0.00">
    </div>

    <div class="form-group">
        <label>Category:</label>
        <input type="text" name="category" required placeholder="Example: Breads, Cakes, Pastries">
    </div>

    <div class="form-group checkbox-group">
        <label>
            <input type="checkbox" name="is_available" value="1" checked> 
            Available
        </label>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn-save">
           Save Product
        </button>
        <button type="button" class="btn-cancel" onclick="window.location.href='/lizas-bakeshop/admin/products.php'">
           Cancel
        </button>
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
        font-size: 1.5rem;
    }

    .page-header h2 i {
        color: #d4a373;
        margin-right: 8px;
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

    .form-group label i {
        color: #d4a373;
        margin-right: 6px;
        width: 18px;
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
        border-color: #d4a373;
        box-shadow: 0 0 0 3px rgba(212, 163, 115, 0.1);
    }

    .checkbox-group label {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
    }

    .checkbox-group label i {
        color: #10b981;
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

    .btn-save,
    .btn-cancel {
        display: inline-block;
        width: 130px;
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
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .btn-save {
        background: #d4a373;
        color: white;
    }

    .btn-save:hover {
        background: #b88b5a;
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

    @media (max-width: 768px) {
        .form-actions {
            flex-direction: column;
            align-items: center;
        }
        
        .btn-save,
        .btn-cancel {
            width: 100%;
        }
    }
</style>

<?php require_once '../includes/footer.php'; ?>