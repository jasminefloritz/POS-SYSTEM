<?php
//ajax\product_edit_ajax.php
session_start();
include('../config/db.php');

/* SECURITY */
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    echo "Unauthorized";
    exit();
}

/* Get POST data */
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$category_id = isset($_POST['category_id']) ? (int)$_POST['category_id'] : 0;
$price = isset($_POST['price']) ? trim($_POST['price']) : '';
$stock = isset($_POST['stock']) ? trim($_POST['stock']) : '';

/* VALIDATION */
if ($id <= 0 || $name == '' || $category_id <= 0 || !is_numeric($price) || !is_numeric($stock) || $stock < 0 || $price < 0) {
    echo "Invalid input!";
    exit();
}

/* UPDATE DATABASE */
$stmt = $conn->prepare("UPDATE products SET name=?, category_id=?, price=?, stock=? WHERE id=?");
$stmt->bind_param("sidii", $name, $category_id, $price, $stock, $id);

if ($stmt->execute()) {
    echo "success";
} else {
    echo "Failed to update!";
}
