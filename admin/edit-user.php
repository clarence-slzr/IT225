<?php
// Admin access check - tanging admin lang ang pwedeng mag-edit ng user
require_once '../includes/auth.php';
if (!isAdmin()) {
    header("Location: /lizas-bakeshop/dashboard.php");
    exit();
}
require_once '../includes/db.php';
require_once '../includes/header.php';

// Kunin ang user ID mula sa URL at i-validate kung existing
$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

// Kung walang user na nahanap, balik sa users list
if (!$user) {
    header("Location: /lizas-bakeshop/admin/users.php");
    exit();
}
?>

<form action="/lizas-bakeshop/actions/users/edit.php" method="POST">
    <input type="hidden" name="id" value="<?= $user['id'] ?>">

    <div class="form-group">
        <label>Username:</label>
        <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
    </div>

    <div class="form-group">
        <label>Full Name:</label>
        <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" required>
    </div>

    <div class="form-group">
        <label>New Password (leave blank to keep current):</label>
        <input type="password" name="password">
    </div>

    <div class="form-group">
        <label>Role:</label>
        <select name="role">
            <option value="cashier" <?= $user['role'] == 'cashier' ? 'selected' : '' ?>>Cashier</option>
            <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
        </select>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn-update">Update User</button>
        <button type="button" class="btn-cancel" onclick="window.location.href='/lizas-bakeshop/admin/users.php'">Cancel</button>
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

    .form-actions {
        display: flex;
        gap: 15px;
        margin-top: 25px;
    }

    .btn-update,
    .btn-cancel {
        display: inline-block;
        width: 120px;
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

    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            text-align: center;
        }
        
        .form-actions {
            flex-direction: column;
            align-items: center;
        }
        
        .btn-update,
        .btn-cancel {
            width: 100%;
        }
    }
</style>

<?php require_once '../includes/footer.php'; ?>