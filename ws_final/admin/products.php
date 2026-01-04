<?php
//products.php
include('../includes/header.php');
include('../config/db.php');

/* SECURITY */
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

/* FETCH DATA */
$products = mysqli_query($conn, "
    SELECT p.*, c.name AS category
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.is_active = 1
    ORDER BY p.created_at DESC
");


$categories = mysqli_query($conn, "SELECT * FROM categories");
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    body {
        font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        background-color: #f5f7fb;
    }

    /* CARD FORM */
    .card-box,
    .card {
        background: #fff;
        border-radius: 18px;
        padding: 1.8rem;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        margin-bottom: 2rem;
    }

    /* FORM */
    .form-control {
        border-radius: 12px;
        padding: 12px 14px;
        border: 1px solid #e5e7eb;
        background-color: #fafafa;
    }

    .form-control:focus {
        background-color: #fff;
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
    }

    /* BUTTONS */
    .btn {
        font-weight: 500;
        padding: 8px 16px;
    }

    .btn-sm {
        padding: 4px 10px;
        font-size: 0.875rem;
    }

    /* TABLE */
    .table {
        background: #fff;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
    }

    .table th {
        background-color: #f1f3f8;
        font-weight: 600;
        border: none;
    }

    .table td {
        border-color: #eef0f4;
        vertical-align: middle;
    }

    /* LOW STOCK WARNING */
    .low-stock {
        background-color: #ff9191ff !important;
        /* soft red */
    }

    .low-stock td {
        background-color: #ff9191ff !important;
    }

    .low-stock .stock-warning {
        color: #dc2626;
        font-weight: 700;
    }
</style>

<div class="container d-flex justify-content-center">
    <div style="width: 100%; max-width: 1100px;">

        <h3 class="mb-3">Manage Products</h3>

        <!-- ALERT MESSAGE -->
        <?php if (isset($_GET['msg'])) { ?>
            <div class="alert alert-success"><?= $_GET['msg']; ?></div>
        <?php } ?>

        <!-- ADD PRODUCT FORM -->
        <div class="card-box">
            <form action="product_save.php" method="POST" id="productForm">
                <div class="row g-3">

                    <div class="col-md-3">
                        <label>Product Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="col-md-3">
                        <label>Category</label>
                        <input list="categoryList" id="categoryInput" class="form-control" placeholder="Type or select category" required>
                        <datalist id="categoryList">
                            <?php while ($c = mysqli_fetch_assoc($categories)) { ?>
                                <option data-id="<?= $c['id']; ?>" value="<?= $c['name']; ?>"></option>
                            <?php } ?>
                        </datalist>
                        <input type="hidden" name="category_id" id="category_id">
                    </div>

                    <div class="col-md-2">
                        <label>Price (₱)</label>
                        <input type="number" name="price" step="0.01" class="form-control" required>
                    </div>

                    <div class="col-md-2">
                        <label>Stock</label>
                        <input type="number" name="stock" class="form-control" required>
                    </div>

                    <div class="col-md-2 d-grid align-items-end">
                        <button class="btn btn-success">Save Product</button>
                    </div>

                </div>
            </form>
        </div>

        <div class="mb-3">
            <input type="text" id="productSearch" class="form-control"
                placeholder="Search by product name, category, or ID...">
        </div><br>


        <!-- PRODUCT TABLE -->
        <table class="table table-bordered table-striped" id="productTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($p = mysqli_fetch_assoc($products)) { ?>
                    <tr class="<?= ($p['stock'] < 20) ? 'low-stock' : '' ?>">
                        <td><?= $p['id']; ?></td>
                        <td><?= $p['name']; ?></td>
                        <td><?= $p['category']; ?></td>
                        <td>₱<?= number_format($p['price'], 2); ?></td>
                        <td class="<?= ($p['stock'] < 20) ? 'stock-warning' : '' ?>">
                            <?= $p['stock']; ?>
                        </td>

                        <td class="text-center">
                            <a href="product_edit.php?id=<?= $p['id']; ?>" class="btn btn-primary btn-sm me-2" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <a href="product_delete.php?id=<?= $p['id']; ?>" class="btn btn-danger btn-sm" title="Delete"
                                onclick="return confirm('Delete this product?')">
                                <i class="bi bi-trash-fill"></i>
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<script src="../assets/js/jquery-3.7.1.js"></script>

<script>
    $(document).ready(function() {

        // Category selection
        $('#categoryInput').on('input', function() {
            let input = $(this).val();
            let found = false;

            $('#categoryList option').each(function() {
                if ($(this).val() === input) {
                    $('#category_id').val($(this).data('id'));
                    found = true;
                }
            });

            if (!found) {
                $('#category_id').val('');
            }
        });

        // Validate category before submit
        $('#productForm').on('submit', function() {
            if ($('#category_id').val() === '') {
                alert('Please select a valid category from the list.');
                return false;
            }
        });

    });

    $(document).ready(function() {
        $("#productSearch").on("keyup", function() {
            let value = $(this).val().toLowerCase();

            $("#productTable tbody tr").filter(function() {
                $(this).toggle(
                    $(this).text().toLowerCase().indexOf(value) > -1
                );
            });
        });
    });
</script>

<?php include('../includes/footer.php'); ?>