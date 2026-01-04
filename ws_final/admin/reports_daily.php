<?php
//admin\reports_daily.php
date_default_timezone_set('Asia/Manila');

include('../includes/header.php');
include('../config/db.php');

// ---------- DAILY SALES ----------
$today = date('Y-m-d');
$dailyQuery = "
    SELECT 
        COALESCE(SUM(total), 0) AS total,
        COUNT(id) AS cnt
    FROM transactions
    WHERE created_at BETWEEN '$today 00:00:00' AND '$today 23:59:59'
";
$dailyResult = mysqli_query($conn, $dailyQuery);
$daily = mysqli_fetch_assoc($dailyResult);

// ---------- MONTHLY SALES ----------
$monthStart = date('Y-m-01');
$monthEnd   = date('Y-m-t');
$monthlyQuery = "
    SELECT 
        COALESCE(SUM(total), 0) AS total,
        COUNT(id) AS cnt
    FROM transactions
    WHERE created_at BETWEEN '$monthStart 00:00:00' AND '$monthEnd 23:59:59'
";
$monthlyResult = mysqli_query($conn, $monthlyQuery);
$monthly = mysqli_fetch_assoc($monthlyResult);

// ---------- INVENTORY REPORT ----------
$inventoryQuery = "
    SELECT 
        COUNT(id) AS total_products,
        SUM(stock) AS total_stock,
        SUM(CASE WHEN stock < 5 THEN 1 ELSE 0 END) AS low_stock
    FROM products
";
$inventoryResult = mysqli_query($conn, $inventoryQuery);
$inventory = mysqli_fetch_assoc($inventoryResult);
?>

<style>
    body {
        font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        background-color: #f5f7fb;
    }

    h3 {
        font-weight: 600;
        margin-bottom: 1.5rem;
    }

    .card-box {
        background: #ffffff;
        border-radius: 18px;
        padding: 2rem;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        margin-bottom: 2rem;
        text-align: center;
    }

    .card-box p {
        font-size: 1.25rem;
        font-weight: 500;
        margin: 0.5rem 0;
    }

    .total-sales {
        color: #6366f1;
        font-size: 1.5rem;
        font-weight: 700;
    }

    .total-transactions {
        color: #16a34a;
    }

    .inventory-stat {
        color: #ef4444;
        font-size: 1.25rem;
        font-weight: 600;
    }
</style>

<div class="container">
    <h3 class="text-center mb-4">Reports Dashboard</h3>

    <div class="row g-4">

        <!-- SALES REPORT TABLE -->
        <div class="col-md-8">
            <div class="card-box text-start">
                <h5 class="mb-3">Sales Summary</h5>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th>Period</th>
                                <th>Total Sales</th>
                                <th>Transactions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    Daily <br>
                                    <small class="text-muted"><?= date('F d, Y') ?></small>
                                </td>
                                <td class="fw-semibold text-primary">
                                    ₱<?= number_format($daily['total'], 2) ?>
                                </td>
                                <td class="text-success fw-semibold">
                                    <?= $daily['cnt'] ?>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    Monthly <br>
                                    <small class="text-muted"><?= date('F Y') ?></small>
                                </td>
                                <td class="fw-semibold text-primary">
                                    ₱<?= number_format($monthly['total'], 2) ?>
                                </td>
                                <td class="text-success fw-semibold">
                                    <?= $monthly['cnt'] ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- INVENTORY QUICK ACCESS -->
        <div class="col-md-4">
            <div class="card-box text-start">
                <h5 class="mb-3">Inventory Overview</h5>

                <p>Total Products: <strong><?= $inventory['total_products'] ?></strong></p>
                <p>Total Stock: <strong><?= $inventory['total_stock'] ?></strong></p>
                <p class="inventory-stat">
                    Low Stock Items: <?= $inventory['low_stock'] ?>
                </p>

                <hr>

                <!-- future ready buttons -->
                <div class="d-grid gap-2">
                    <a href="products.php" class="btn btn-outline-primary btn-sm">
                        Manage Products
                    </a>
                    <a href="categories.php" class="btn btn-outline-secondary btn-sm">
                        Manage Categories
                    </a>
                </div>
            </div>
        </div>

    </div>


    <?php include('../includes/footer.php'); ?>