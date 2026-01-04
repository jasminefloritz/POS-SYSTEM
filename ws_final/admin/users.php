<?php
//admin\users.php
include('../includes/header.php');
include('../config/db.php');

$users = mysqli_query($conn, "SELECT * FROM users");
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link rel="stylesheet" href="C:\XAMPP\htdocs\WEBSYS_FINAL\ws_final\assets\css\style.css">


<div class="container d-flex justify-content-center">
    <div style="width: 100%; max-width: 1100px;">


        <h3>User Management</h3>

        <div class="card-box">
            <form action="user_save.php" method="POST">
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="email" name="username" placeholder="Email" required class="form-control">
                    </div>
                    <div class="col-md-4">
                        <input type="password" name="password" placeholder="Password" required class="form-control">
                    </div>
                    <div class="col-md-3">
                        <select name="role" class="form-control">
                            <option value="admin">Admin</option>
                            <option value="cashier">Cashier</option>
                        </select>
                    </div>
                    <div class="col-md-1 d-grid">
                        <button class="btn btn-primary">Add</button>
                    </div>
                </div>
            </form>
        </div>

        <table class="table">
            <tr>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th class="text-center">Action</th>
            </tr>

            <?php while ($u = mysqli_fetch_assoc($users)) { ?>
                <tr>
                    <td><?= $u['username'] ?></td>
                    <td>
                        <span class="badge-role <?= $u['role'] == 'admin' ? 'badge-admin' : 'badge-cashier' ?>">
                            <?= ucfirst($u['role']) ?>
                        </span>
                    </td>
                    <td>
                        <span class="<?= $u['status'] == 'active' ? 'status-active' : 'status-inactive' ?>">
                            <?= ucfirst($u['status']) ?>
                        </span>
                    </td>
                    <td class="text-center action-icons d-flex justify-content-center align-items-center">
                        <!-- Toggle Switch -->
                        <label class="switch me-3">
                            <input type="checkbox" <?= $u['status'] == 'active' ? 'checked' : '' ?>
                                onclick="window.location.href='user_status.php?id=<?= $u['id'] ?>'"
                                title="<?= ucfirst($u['status']) ?>">
                            <span class="slider"></span>
                        </label>

                        <!-- Edit Icon -->
                        <a href="user_edit.php?id=<?= $u['id'] ?>" class="text-primary me-3" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </a>

                        <!-- Delete Icon -->
                        <a href="user_delete.php?id=<?= $u['id'] ?>" class="text-danger" title="Delete"
                            onclick="return confirm('Are you sure you want to delete this user?');">
                            <i class="bi bi-trash-fill"></i>
                        </a>
                    </td>





                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</div>
<?php include('../includes/footer.php'); ?>