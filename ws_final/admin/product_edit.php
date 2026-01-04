<?php
//admin\product_edit.php
include('../includes/header.php');
include('../config/db.php');

/* SECURITY */
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

/* GET PRODUCT */
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: products.php");
    exit();
}

$productQuery = $conn->query("SELECT * FROM products WHERE id=$id");
$product = $productQuery->fetch_assoc();
if (!$product) {
    header("Location: products.php");
    exit();
}

$categoriesQuery = $conn->query("SELECT * FROM categories");
$categories = [];
while ($c = $categoriesQuery->fetch_assoc()) {
    $categories[$c['id']] = $c['name'];
}
?>

<div class="container mt-4">
    <h3>Edit Product</h3>
    <div id="successMsg" class="alert alert-success" style="display:none;"></div>

    <form id="editProductForm">
        <div class="row g-3">
            <div class="col-md-3">
                <label>Product Name</label>
                <input type="text" id="name" class="form-control" value="<?= htmlspecialchars($product['name']); ?>" required>
            </div>
            <div class="col-md-3">
                <label>Category</label>
                <select id="category_id" class="form-select" required>
                    <?php foreach ($categories as $cid => $cname) { ?>
                        <option value="<?= $cid ?>" <?= $cid == $product['category_id'] ? 'selected' : '' ?>><?= $cname ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-2">
                <label>Price (₱)</label>
                <input type="number" id="price" class="form-control" step="0.01" value="<?= $product['price']; ?>" required>
            </div>
            <div class="col-md-2">
                <label>Stock</label>
                <input type="number" id="stock" class="form-control" value="<?= $product['stock']; ?>" required>
            </div>
            <div class="col-md-2 d-grid">
                <button type="button" id="saveBtn" class="btn btn-success mt-4">Save</button>
            </div>
        </div>
    </form>
</div>

<script src="../assets/js/jquery-3.7.1.js"></script>
<script>
    $(document).ready(function() {
        $('#saveBtn').click(function() {
            let id = <?= (int)$product['id']; ?>;
            let name = $('#name').val().trim();
            let category_id = $('#category_id').val();
            let price = $('#price').val().trim();
            let stock = $('#stock').val().trim();

            if (name === '' || price === '' || stock === '') {
                alert('Please fill all fields.');
                return;
            }
            if (!/^\d+(\.\d{1,2})?$/.test(price)) {
                alert('Price must be a valid number (up to 2 decimals).');
                return;
            }
            if (!/^\d+$/.test(stock)) {
                alert('Stock must be a whole number.');
                return;
            }

            $.post('../ajax/product_edit_ajax.php', {
                id: id,
                name: name,
                category_id: category_id,
                price: price,
                stock: stock
            }, function(response) {
                response = response.trim();
                if (response === 'success') {
                    $('#successMsg').text('Item successfully updated! Redirecting...').fadeIn();

                    // redirect after 1.5s
                    setTimeout(function() {
                        window.location.href = 'products.php?msg=Product updated successfully';
                    }, 1500);
                } else {
                    alert(response);
                }
            }).fail(function() {
                alert('AJAX request failed. Check console/network for errors.');
            });
        });
    });
</script>