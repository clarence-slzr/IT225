<?php
require_once '../includes/auth.php';
if (!isAdmin()) {
    header("Location: /lizas-bakeshop/dashboard.php");
    exit();
}
require_once '../includes/db.php';
require_once '../includes/header.php';

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Get total count
$totalCount = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalPages = ceil($totalCount / $limit);

// Get users
$users = $conn->query("
    SELECT id, username, full_name, role, created_at FROM users 
    ORDER BY id ASC 
    LIMIT $limit OFFSET $offset
")->fetchAll();

// Get statistics
$totalUsers = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$adminCount = $conn->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
$cashierCount = $conn->query("SELECT COUNT(*) FROM users WHERE role = 'cashier'")->fetchColumn();
?>

<div class="users-container">
    <div class="page-header">
        <h2><i class="fas fa-users"></i> Manage Users</h2>
        <a href="/lizas-bakeshop/admin/add-user.php" class="btn-add-user">
            <i class="fas fa-plus"></i> Add New User
        </a>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-row">
        <div class="stat-mini-card">
            <div class="stat-mini-icon"><i class="fas fa-users"></i></div>
            <div class="stat-mini-info">
                <span class="stat-mini-value"><?= $totalUsers ?></span>
                <span class="stat-mini-label">Total Users</span>
            </div>
        </div>
        <div class="stat-mini-card">
            <div class="stat-mini-icon"><i class="fas fa-crown"></i></div>
            <div class="stat-mini-info">
                <span class="stat-mini-value"><?= $adminCount ?></span>
                <span class="stat-mini-label">Administrators</span>
            </div>
        </div>
        <div class="stat-mini-card">
            <div class="stat-mini-icon"><i class="fas fa-cash-register"></i></div>
            <div class="stat-mini-info">
                <span class="stat-mini-value"><?= $cashierCount ?></span>
                <span class="stat-mini-label">Cashiers</span>
            </div>
        </div>
    </div>

    <!-- Users Table -->
    <div class="data-card">
        <div class="card-header">
            <h3><i class="fas fa-table"></i> User Accounts</h3>
            <span class="record-count"><?= $totalUsers ?> total users</span>
        </div>

        <div class="table-responsive">
            <table class="users-table">
                <thead>
                    <tr>
                        <th style="width: 5%; text-align: center;">ID</th>
                        <th style="width: 20%; text-align: left;">Username</th>
                        <th style="width: 25%; text-align: left;">Full Name</th>
                        <th style="width: 12%; text-align: center;">Role</th>
                        <th style="width: 18%; text-align: center;">Created At</th>
                        <th style="width: 20%; text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($users) > 0): ?>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td style="text-align: center;"><?= $u['id'] ?>
                                <td style="text-align: left;"><?= htmlspecialchars($u['username']) ?>
                                <td style="text-align: left;"><?= htmlspecialchars($u['full_name']) ?>
                                <td style="text-align: center;">
                                    <span class="role-badge <?= $u['role'] == 'admin' ? 'role-admin' : 'role-cashier' ?>">
                                        <?= $u['role'] == 'admin' ? ' Admin' : ' Cashier' ?>
                                    </span>
                                
                                <td style="text-align: center;"><?= date('M d, Y', strtotime($u['created_at'])) ?>
                                <td style="text-align: center;">
                                    <a href="/lizas-bakeshop/admin/edit-user.php?id=<?= $u['id'] ?>" class="btn-edit">Edit</a>
                                    <?php if ($u['role'] != 'admin'): ?>
                                        <span class="action-separator">|</span>
                                        <a href="/lizas-bakeshop/actions/users/delete.php?id=<?= $u['id'] ?>" class="btn-delete" onclick="return confirm('Are you sure?')">Delete</a>
                                    <?php else: ?>
                                        <span class="protected-badge">Protected</span>
                                    <?php endif; ?>
                                
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr class="empty-row">
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="fas fa-inbox empty-icon"></i>
                                    <p>No users found</p>
                                    <small>Click "Add New User" to get started</small>
                                </div>
                            
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <div class="pagination-info">
                    Showing <?= $offset + 1 ?> to <?= min($offset + $limit, $totalCount) ?> of <?= $totalCount ?> users
                </div>
                <div class="pagination-links">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?= $page - 1 ?>" class="page-link">← Previous</a>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <?php if ($i == $page): ?>
                            <span class="page-current"><?= $i ?></span>
                        <?php else: ?>
                            <a href="?page=<?= $i ?>" class="page-link"><?= $i ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($page < $totalPages): ?>
                        <a href="?page=<?= $page + 1 ?>" class="page-link">Next →</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .users-container {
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

    .btn-add-user {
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

    .btn-add-user:hover {
        background: #b88b5a;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(212, 163, 115, 0.3);
        color: white;
    }

    .stats-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 15px;
    }

    .stat-mini-card {
        background: white;
        border-radius: 12px;
        padding: 15px;
        display: flex;
        align-items: center;
        gap: 12px;
        border: 1px solid #e2e8f0;
    }

    .stat-mini-icon {
        width: 45px;
        height: 45px;
        background: #f8fafc;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        color: #d4a373;
    }

    .stat-mini-info {
        display: flex;
        flex-direction: column;
    }

    .stat-mini-value {
        font-size: 1.3rem;
        font-weight: 700;
        color: #5a3a2a;
    }

    .stat-mini-label {
        font-size: 0.7rem;
        color: #888;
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

    .users-table {
        width: 100%;
        border-collapse: collapse;
    }

    .users-table th,
    .users-table td {
        padding: 12px 15px;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
    }

    .users-table th {
        background: #ffffff;
        font-weight: 600;
        color: #475569;
        font-size: 0.75rem;
        text-transform: uppercase;
    }

    .users-table tbody tr:hover {
        background: #f8fafc;
    }

    .role-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 500;
    }

    .role-admin {
        background: #fef3c7;
        color: #d97706;
    }

    .role-cashier {
        background: #e0e7ff;
        color: #4f46e5;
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

    .btn-delete {
        color: #ef4444;
        text-decoration: none;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .btn-delete:hover {
        color: #dc2626;
        text-decoration: underline;
    }

    .action-separator {
        color: #cbd5e1;
        margin: 0 5px;
    }

    .protected-badge {
        background: #e2e8f0;
        color: #64748b;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.65rem;
        display: inline-block;
    }

    .pagination {
        padding: 15px 20px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        background: #f8fafc;
    }

    .pagination-info {
        font-size: 0.7rem;
        color: #888;
    }

    .pagination-links {
        display: flex;
        gap: 8px;
        align-items: center;
        flex-wrap: wrap;
    }

    .page-link {
        background: white;
        color: #d4a373;
        padding: 6px 12px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 0.75rem;
        border: 1px solid #e2e8f0;
    }

    .page-link:hover {
        background: #d4a373;
        color: white;
    }

    .page-current {
        background: #d4a373;
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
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
        margin: 0;
        color: #94a3b8;
    }

    .empty-state small {
        color: #cbd5e1;
    }

    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            text-align: center;
        }

        .stats-row {
            grid-template-columns: 1fr;
        }

        .users-table th,
        .users-table td {
            padding: 8px 10px;
            font-size: 0.7rem;
        }

        .pagination {
            flex-direction: column;
            text-align: center;
        }
    }
</style>

<?php require_once '../includes/footer.php'; ?>