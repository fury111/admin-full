<?php
include 'admin_header.php';
require_once 'AdminUser.php'; 

$adminUser = new AdminUser();
$users = $adminUser->getAllUsers(); 
?>

<div class="container-fluid mt-4">
    <div class="row">
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Manage Users</h1>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <input type="text" id="searchUsers" class="form-control" placeholder="Search users...">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-sm" id="usersTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Registration Date</th>
                            <th>actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($users)): ?>
                            <tr>
                                <td colspan="5" class="text-center">No users found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($users as $user): ?>
                                
                                <tr 
                                    data-user-id="<?= htmlspecialchars($user['user_id']) ?>"
                                    data-user-name="<?= htmlspecialchars(strtolower($user['first_name'] . ' ' . $user['last_name'])) ?>"
                                    data-email="<?= htmlspecialchars(strtolower($user['email'])) ?>"
                                >   
                                    <td><?= htmlspecialchars($user['user_id']) ?></td>
                                    <td><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></td>
                                    <td><?= htmlspecialchars($user['email']) ?></td>
                                    <td>
                                        <span class="badge 
                                            <?php 
                                            if ($user['role'] === 'admin') echo 'bg-danger'; 
                                            elseif ($user['role'] === 'user') echo 'bg-success'; 
                                            else echo 'bg-secondary'; 
                                            ?>">
                                            <?= htmlspecialchars($user['role']) ?>
                                        </span>
                                    </td>
                                    <td><?= htmlspecialchars($user['created_at']) ?></td>
                                    <td>
    <?php if ($user['role'] !== 'admin'): ?>
        <a 
            href="soft_delete_user.php?id=<?= $user['user_id'] ?>" 
            class="btn btn-sm btn-outline-danger"
            onclick="return confirm('Are you sure you want to delete this user? This will hide them from the system.');"
        >
            Delete
        </a>
    <?php else: ?>
        <span class="text-muted">—</span>
    <?php endif; ?>
</td>
                                </tr>
                                
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<script src="../Assets/java.js"></script>

<?php include 'admin_footer.php'; ?>