<?php
//ajax\save_transac.php
// Reformed to fit new POS structure
include('../config/db.php');
session_start();

$cashier_id = $_SESSION['user']['id'];
$cart = $_POST['cart'];
$total = $_POST['total'];
$tax = $_POST['tax'];
$discount = $_POST['discount'];
$payment = $_POST['payment'];
$change = $_POST['change'];

$q = "INSERT INTO transactions
(cashier_id,total,tax,discount,payment,change_amount) VALUES
($cashier_id,$total,$tax,$discount,$payment,$change)
";

if (mysqli_query($conn, $q) === TRUE) {
    $transac_id = mysqli_insert_id($conn);
    foreach ($cart as $pid => $item) {
        $qty = $item['qty'];
        $price = $item['price'];
        $subtotal = $qty * $price;

        $save_transaction = "INSERT INTO transaction_items
            (transaction_id,product_id,quantity,subtotal)
            VALUES ($transac_id,$pid,$qty,$subtotal)";
        mysqli_query($conn, $save_transaction);

        $update_stock = "UPDATE products SET stock = stock - $qty WHERE id=$pid";
        mysqli_query($conn, $update_stock);

        $activity_log = "INSERT INTO activity_log (user_id,action) VALUES
            ($cashier_id,'Completed transaction #$transac_id')";
        mysqli_query($conn, $activity_log);

        echo json_encode(['status' => 'success']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
}
