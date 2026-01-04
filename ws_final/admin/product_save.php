<?php
//admin\product_save.php
include('../config/db.php');
session_start();

$name = mysqli_real_escape_string($conn, $_POST['name']);
$category_id = (int)$_POST['category_id'];
$price = (float)$_POST['price'];
$stock = (int)$_POST['stock'];

/* VALIDATION */
if ($category_id <= 0) {
    die("Invalid category selected");
}

$sql = "
    INSERT INTO products 
    (name, category_id, price, stock, is_active, created_at)
    VALUES 
    ('$name', $category_id, $price, $stock, 1, NOW())
";

if (!mysqli_query($conn, $sql)) {
    die("SQL ERROR: " . mysqli_error($conn));
}

/* ACTIVITY LOG */
mysqli_query($conn, "
    INSERT INTO activity_log (user_id, action)
    VALUES ({$_SESSION['user']['id']}, 'Added product: $name')
");

header("Location: products.php?msg=Product added successfully");
exit();
