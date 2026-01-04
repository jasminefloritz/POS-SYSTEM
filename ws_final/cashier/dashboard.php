<?php
//cashier\dashboard.php
include('../includes/header.php');
include('../config/db.php');

// Security Check
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'cashier') {
    header("Location: ../auth/login.php");
    exit();
}

// Set timezone to match your local time
date_default_timezone_set('Asia/Manila');
$today = date('Y-m-d');

// --- Fetch Today’s Sales ---
$salesQuery = mysqli_query($conn, "
    SELECT IFNULL(SUM(total),0) AS totalSales
    FROM transactions
    WHERE DATE(created_at) = '$today'
");
$salesRow = mysqli_fetch_assoc($salesQuery);

// --- Fetch Transactions Today ---
$transQuery = mysqli_query($conn, "
    SELECT COUNT(*) AS totalTrans
    FROM transactions
    WHERE DATE(created_at) = '$today'
");
$transRow = mysqli_fetch_assoc($transQuery);

// --- Fetch Low Stock Items ---
$lowStockQuery = mysqli_query($conn, "
    SELECT name, stock
    FROM products
    WHERE stock <= 5
    ORDER BY stock ASC
");
?>

<div class="container mt-4">
    <h2 class="mb-4">Cashier Dashboard</h2>


    <!-- SUMMARY CARDS -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Today's Sales</h5>
                    <h3>₱ <?= number_format($salesRow['totalSales'], 2) ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Transactions Today</h5>
                    <h3><?= $transRow['totalTrans'] ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-warning mb-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Low Stock Items</h5>
                    <h3><?= mysqli_num_rows($lowStockQuery) ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- QUICK ACTION BUTTONS -->
    <div class="mb-4">
        <a href="pos.php" class="btn btn-lg btn-success me-2">🛒 Start Transaction</a>
        <a href="transactions.php" class="btn btn-lg btn-info">📄 Transaction History</a>
    </div>

    <!-- LOW STOCK TABLE -->
    <div class="card">
        <div class="card-header bg-dark text-white">
            Low Stock Alert (≤ 5 items)
        </div>
        <div class="card-body">
            <?php if (mysqli_num_rows($lowStockQuery) > 0): ?>
                <table class="table table-bordered table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>Product</th>
                            <th>Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($lowStockQuery)): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td class="text-danger fw-bold"><?= $row['stock'] ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="text-success fw-bold">All products are sufficiently stocked.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>