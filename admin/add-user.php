<?php
// Siguraduhing admin lang ang may access
require_once '../includes/auth.php';
if (!isAdmin()) {
    header("Location: /lizas-bakeshop/dashboard.php");
    exit();
}
require_once '../includes/header.php';

// Ipakita ang error message kung mayroon (galing sa add user process)
if (isset($_SESSION['error'])) {
    echo '<div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px;"> ' . $_SESSION['error'] . '</div>';
    unset($_SESSION['error']); // Tanggalin para hindi na magpakita ulit
}
?>

<h2>Add New User</h2>

<!-- Form para mag-add ng bagong user -->
<form action="/lizas-bakeshop/actions/users/add.php" method="POST">
    <div class="form-group">
        <label>Username:</label>
        <input type="text" name="username" required>
    </div>

    <div class="form-group">
        <label>Full Name:</label>
        <input type="text" name="full_name" required>
    </div>

    <div class="form-group">
        <label>Password:</label>
        <input type="password" name="password" required>
    </div>

    <div class="form-group">
        <label>Role:</label>
        <select name="role">
            <option value="cashier">Cashier</option>
            <option value="admin">Admin</option>
        </select>
    </div>

    <button type="submit" class="btn">Add User</button>
    <a href="/lizas-bakeshop/admin/users.php" class="btn-cancel">Cancel</a>
</form>

<style>
    /* Basic styling para sa form */
    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #b87a4a;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 8px;
    }

    /* Para pantay ang size ng Add User at Cancel buttons */
    .btn,
    .btn-cancel {
        display: inline-block;
        width: 120px;           /* Parehas na lapad */
        text-align: center;     /* Center ang text */
        padding: 10px 0;        /* Parehas na padding */
        font-size: 14px;        /* Parehas na font size */
        box-sizing: border-box; /* Kasama sa sizing ang padding */
    }

    .btn {
        background: #e7b874;
        color: #4a2a1a;
        border: none;
        border-radius: 8px;
        cursor: pointer;
    }

    .btn-cancel {
        background: #ccc;
        color: #333;
        border-radius: 8px;
        text-decoration: none;
        margin-left: 10px;
        border: none;
    }

    /* Hover effects (optional) */
    .btn:hover {
        background: #d4a060;
    }

    .btn-cancel:hover {
        background: #bbb;
    }
</style>
<?php require_once '../includes/footer.php'; ?>