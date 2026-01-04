<?php
//admin\dashboard.php
include('../includes/header.php');
include('../config/db.php');

// if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
//     header("Location: ../auth/login.php");
//     exit();
// }


$totalUsers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM users"))['total'];
$totalProducts = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM products WHERE is_active = 1"))['total'];
$totalSales = mysqli_fetch_assoc(mysqli_query($conn, "SELECT IFNULL(SUM(total),0) total FROM transactions"))['total'];

$lowStock = mysqli_query($conn, "SELECT name,stock FROM products WHERE stock<=20");
?>
<div class="container d-flex justify-content-center">
    <div style="width:100%; max-width:1100px;">

        <h2>Admin Dashboard</h2>

        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h5>Total Users</h5>
                        <h3><?= $totalUsers ?></h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h5>Total Products</h5>
                        <h3><?= $totalProducts ?></h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card bg-dark text-white">
                    <div class="card-body">
                        <h5>Total Sales</h5>
                        <h3>₱<?= number_format($totalSales, 2) ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-3">
            <a href="users.php" class="btn btn-outline-primary">Manage Users</a>
            <a href="products.php" class="btn btn-outline-success">Manage Products</a>
            <a href="categories.php" class="btn btn-outline-warning">Categories</a>
            <a href="reports_daily.php" class="btn btn-outline-dark">Reports</a>
            <a href="business_setting.php" class="btn btn-outline-warning">Business Settings</a>
        </div>

        <h5>Low Stock Alerts</h5>
        <table class="table table-bordered">
            <tr>
                <th>Product</th>
                <th>Stock</th>
            </tr>
            <?php if (mysqli_num_rows($lowStock) > 0): ?>
                <?php while ($r = mysqli_fetch_assoc($lowStock)) { ?>
                    <tr>
                        <td><?= htmlspecialchars($r['name']) ?></td>
                        <td class="text-danger fw-bold"><?= $r['stock'] ?></td>
                    </tr>
                <?php } ?>
            <?php else: ?>
                <tr>
                    <td colspan="2" class="text-center">No low stock products yet.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</div>


<?php include('../includes/footer.php'); ?>