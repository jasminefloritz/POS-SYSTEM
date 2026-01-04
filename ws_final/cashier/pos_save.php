<?php
//cashier\pos_save.php
include('../config/db.php');
session_start();

$cashier_id = $_SESSION['user']['id'];
$items = $_POST['items']; // matches form input name
$payment = floatval($_POST['payment']);
$discount = floatval($_POST['discount'] ?? 0);
$total = 0;

$customer_id = null; // default for walk-in

$customer_name = trim($_POST['customer_name'] ?? '');
$customer_contact = trim($_POST['customer_contact'] ?? '');

if (!empty($customer_name)) {
    // Insert customer into database
    $stmt = $conn->prepare("INSERT INTO customers (name, contact, created_at) VALUES (?, ?, NOW())");
    $stmt->bind_param("ss", $customer_name, $customer_contact);
    $stmt->execute();

    $customer_id = $stmt->insert_id; // capture inserted customer ID
}


/* Calculate total */
foreach ($items as $pid => $qty) {
    $qty = intval($qty);
    if ($qty > 0) {
        $p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT price, stock FROM products WHERE id=$pid"));

        // Ensure stock is sufficient
        if ($qty > $p['stock']) $qty = $p['stock'];

        $subtotal = $p['price'] * $qty;
        $total += $subtotal;
    }
}

$total_after_discount = $total - $discount;
$tax = $total_after_discount * 0.12;
$grandTotal = $total_after_discount + $tax;
$change = $payment - $grandTotal;

/* Save transaction */
mysqli_query($conn, "INSERT INTO transactions 
(cashier_id, customer_id, total, tax, discount, payment, change_amount, created_at)
VALUES ($cashier_id, " . ($customer_id ?? 'NULL') . ", $grandTotal, $tax, $discount, $payment, $change, NOW())");

$trans_id = mysqli_insert_id($conn);

/* Save items + update stock */
foreach ($items as $pid => $qty) {
    $qty = intval($qty);
    if ($qty > 0) {
        $p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT price, stock FROM products WHERE id=$pid"));
        if ($qty > $p['stock']) $qty = $p['stock'];

        $subtotal = $p['price'] * $qty;

        mysqli_query($conn, "INSERT INTO transaction_items
        (transaction_id, product_id, quantity, subtotal)
        VALUES ($trans_id, $pid, $qty, $subtotal)");

        // Deduct stock
        mysqli_query($conn, "UPDATE products SET stock = stock - $qty WHERE id=$pid");
    }
}

/* Activity log */
mysqli_query($conn, "INSERT INTO activity_log (user_id, action)
VALUES ($cashier_id, 'Completed transaction #$trans_id')");

/* Fetch transaction details for receipt */
$trans = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT t.*, u.full_name AS cashier_name,
           c.name AS customer_name,
           c.contact AS customer_contact
    FROM transactions t
    LEFT JOIN users u ON t.cashier_id = u.id
    LEFT JOIN customers c ON t.customer_id = c.id
    WHERE t.id = $trans_id
"));


$items_query = mysqli_query($conn, "
    SELECT ti.*, p.name AS product_name, p.price
    FROM transaction_items ti
    JOIN products p ON ti.product_id = p.id
    WHERE ti.transaction_id = $trans_id
");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Receipt #<?= $trans_id ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            padding: 20px;
        }

        .receipt {
            max-width: 400px;
            margin: auto;
            border: 1px solid #333;
            padding: 15px;
        }

        .receipt h3 {
            text-align: center;
            margin-bottom: 20px;
        }

        .table td,
        .table th {
            padding: .3rem;
        }

        .btn-print {
            margin-top: 15px;
        }

        @media print {
            .btn-print {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="receipt">
        <h3>POS Receipt</h3>
        <p><strong>Transaction #:</strong> <?= $trans_id ?></p>
        <p><strong>Cashier:</strong> <?= htmlspecialchars($trans['cashier_name']) ?></p>
        <p><strong>Customer:</strong> <?= $trans['customer_name'] ?: 'Walk-in' ?></p>
        <?php if ($trans['customer_contact']) echo "<p><strong>Contact:</strong> {$trans['customer_contact']}</p>"; ?>
        <hr>

        <table class="table table-sm table-borderless">
            <thead>
                <tr>
                    <th>Product</th>
                    <th class="text-end">Qty</th>
                    <th class="text-end">Price</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($item = mysqli_fetch_assoc($items_query)) { ?>
                    <tr>
                        <td><?= htmlspecialchars($item['product_name']) ?></td>
                        <td class="text-end"><?= $item['quantity'] ?></td>
                        <td class="text-end">₱<?= number_format($item['price'], 2) ?></td>
                        <td class="text-end">₱<?= number_format($item['subtotal'], 2) ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <hr>
        <p><strong>Subtotal:</strong> ₱<?= number_format($trans['total'] - $trans['tax'] + $trans['discount'], 2) ?></p>
        <p><strong>Discount:</strong> ₱<?= number_format($trans['discount'], 2) ?></p>
        <p><strong>VAT (12%):</strong> ₱<?= number_format($trans['tax'], 2) ?></p>
        <p class="fw-bold">Grand Total: ₱<?= number_format($trans['total'], 2) ?></p>
        <p><strong>Payment Received:</strong> ₱<?= number_format($trans['payment'], 2) ?></p>
        <p><strong>Change:</strong> ₱<?= number_format($trans['change_amount'], 2) ?></p>

        <button class="btn btn-primary btn-print w-100" onclick="window.print(); setTimeout(()=>{ window.location='transactions.php'; }, 100);">
            Print Receipt
        </button>
    </div>

</body>

</html>