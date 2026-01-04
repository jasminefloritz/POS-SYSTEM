<?php
//admin\product_delete.php
include('../config/db.php');

$id = $_GET['id'];

// Soft delete
mysqli_query($conn, "UPDATE products SET is_active=0 WHERE id=$id");

header("Location: products.php");
