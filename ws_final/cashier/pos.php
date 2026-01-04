<?php
//cashier\pos.php
include('../includes/header.php');
include('../config/db.php');

// Security Check
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'cashier') {
    header("Location: ../auth/login.php");
    exit();
}

$customers = mysqli_query($conn, "SELECT * FROM customers");
$products = mysqli_query($conn, "SELECT * FROM products WHERE stock > 0 AND is_active=1 ORDER BY created_at DESC");

?>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Select Products</h5>
                    <div class="input-group mb-0" style="width: 300px;">
                        <span class="input-group-text bg-light"><i class="bi bi-search"></i> Search</span>
                        <input type="text" id="productSearch" class="form-control" placeholder="Type product name...">
                    </div>
                </div>
                <div class="card-body" style="max-height: 600px; overflow-y: auto;">
                    <table class="table table-hover" id="productTable">
                        <thead class="table-light" style="position: sticky; top: 0;">
                            <tr>
                                <th>ID</th> <!-- Hidden ID column -->
                                <th>Product</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th width="150">Qty to Sell</th>
                            </tr>
                        </thead>
                        <form id="posForm" action="pos_save.php" method="POST">
                            <tbody>
                                <?php while ($row = mysqli_fetch_assoc($products)) { ?>
                                    <tr class="product-row">
                                        <td class="product-id"><?= $row['id']; ?></td>
                                        <td class="product-name fw-bold"><?= $row['name']; ?></td>
                                        <td class="product-price" data-price="<?= $row['price']; ?>">
                                            ₱<?= number_format($row['price'], 2); ?>
                                        </td>

                                        <td><span class="badge bg-warning text-b"><?= $row['stock']; ?></span></td>
                                        <td>
                                            <input type="number" name="items[<?= $row['id']; ?>]"
                                                min="0" max="<?= $row['stock']; ?>"
                                                class="form-control form-control-sm qty-input">
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Checkout Summary</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3 row g-2">
                        <div class="col-md-6">
                            <label class="form-label">Customer Name (Optional)</label>
                            <input type="text" name="customer_name" class="form-control" placeholder="Customer Name">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Contact Number (Optional)</label>
                            <input type="text" name="customer_contact" class="form-control" placeholder="Contact Number">
                        </div>
                    </div>



                    <div class="mb-3">
                        <label class="form-label fw-bold">Discount Type</label>
                        <select name="discount_type" id="discountType" class="form-select">
                            <option value="none">No Discount</option>
                            <option value="senior">Senior Citizen (20% + VAT Exempt)</option>
                            <option value="pwd">PWD (20% + VAT Exempt)</option>
                        </select>
                    </div>

                    <!-- Hidden discount value (auto-calculated) -->
                    <input type="hidden" name="discount" id="discount" value="0">


                    <!-- DISPLAY CALCULATED TOTALS -->
                    <div class="mb-2">
                        <p>Subtotal: ₱<span id="subtotalDisplay">0.00</span></p>
                        <p class="text-danger">Discount: ₱<span id="discountDisplay">0.00</span></p>
                        <p>VAT: ₱<span id="taxDisplay">0.00</span></p>
                        <hr>
                        <p class="fw-bold fs-5">Grand Total: ₱<span id="grandTotalDisplay">0.00</span></p>
                    </div>


                    <div class="mb-3">
                        <label class="form-label text-danger fw-bold">Payment Received (₱)</label>
                        <input type="number" step="0.01" name="payment" id="paymentInput" class="form-control form-control-lg" required>
                    </div>

                    <button type="submit" class="btn btn-success btn-lg w-100 mt-3">Complete Transaction</button>
                </div>

            </div>
        </div>
    </div>
</div>

<script src="../assets/js/jquery-3.7.1.min.js"></script>
<script>
    $(document).ready(function() {
        $("#productSearch").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("#productTable tbody tr").filter(function() {
                var name = $(this).find(".product-name").text().toLowerCase();
                var id = $(this).find(".product-id").text().toLowerCase();
                $(this).toggle(name.indexOf(value) > -1 || id.indexOf(value) > -1);
            });
        });

    });

    function updateTotals() {
        let subtotal = 0;

        $(".qty-input").each(function() {
            let qty = parseFloat($(this).val()) || 0;

            let price = parseFloat(
                $(this).closest("tr")
                .find(".product-price")
                .data("price")
            ) || 0;


            subtotal += qty * price;
        });

        let discountType = $("#discountType").val();
        let discount = 0;
        let tax = 0;

        if (discountType === "senior" || discountType === "pwd") {
            discount = subtotal * 0.20;
            tax = 0;
        } else {
            tax = subtotal * 0.12;
        }

        let grandTotal = subtotal - discount + tax;

        $("#subtotalDisplay").text(subtotal.toFixed(2));
        $("#discountDisplay").text(discount.toFixed(2));
        $("#taxDisplay").text(tax.toFixed(2));
        $("#grandTotalDisplay").text(grandTotal.toFixed(2));
        $("#discount").val(discount.toFixed(2));

        return grandTotal;
    }

    $(document).ready(function() {
        // Update totals when quantity or discount changes
        $(".qty-input, #discountType").on("input change", updateTotals);

        // Validate payment on submit
        $("#posForm").on("submit", function(e) {
            let grandTotal = updateTotals();
            let payment = parseFloat($("#paymentInput").val()) || 0;

            if (payment < grandTotal) {
                alert(`Payment is insufficient! Grand Total is ₱${grandTotal.toFixed(2)}`);
                e.preventDefault(); // stop form submission
            }
        });

        // Initialize totals on page load
        updateTotals();
    });
    $("#discountType").on("change", function() {
        if (this.value !== "none") {
            alert("⚠️ Senior/PWD discount applied.\nVAT will be exempted.");
        }
    });
</script>

<?php include('../includes/footer.php'); ?>