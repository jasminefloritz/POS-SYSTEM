<?php
//admin\user_edit.php
include('../config/db.php');
session_start();

// Only allow admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Get user ID
if (!isset($_GET['id'])) {
    header("Location: users.php");
    exit();
}

$id = (int)$_GET['id'];
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$id"));

if (!$user) {
    $_SESSION['error'] = "User not found.";
    header("Location: users.php");
    exit();
}

// Process form submission
if (isset($_POST['save'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $role = $_POST['role'];
    $password = $_POST['password'];

    if (!empty($password)) {
        $password_hashed = password_hash($password, PASSWORD_DEFAULT);
        $query = "UPDATE users SET username='$username', role='$role', password='$password_hashed' WHERE id=$id";
    } else {
        $query = "UPDATE users SET username='$username', role='$role' WHERE id=$id";
    }

    $update = mysqli_query($conn, $query);

    if ($update) {
        $_SESSION['success'] = "User updated successfully.";
    } else {
        $_SESSION['error'] = "Failed to update user.";
    }

    header("Location: users.php");
    exit();
}
?>

<?php include('../includes/header.php'); ?>

<div class="container d-flex justify-content-center">
    <div style="width: 100%; max-width: 600px;">
        <h3>Edit User</h3>
        <div class="card-box">
            <form action="" method="POST">
                <div class="mb-3">
                    <input type="email" placeholder="Edit email" name="username" class="form-control" value="<?= $user['username'] ?>" required>
                </div>
                <div class="mb-3">
                    <input type="password" placeholder="Edit password (optional)" name="password" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Role</label>
                    <select name="role" class="form-control" required>
                        <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                        <option value="cashier" <?= $user['role'] == 'cashier' ? 'selected' : '' ?>>Cashier</option>
                    </select>
                </div>
                <div class="d-grid">
                    <button type="submit" name="save" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>