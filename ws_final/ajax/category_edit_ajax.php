<?php
//ajax\category_edit_ajax.php
include('../config/db.php');
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    echo 'Unauthorized';
    exit();
}

$id = (int)$_POST['id'];
$name = trim($_POST['name']);

if ($id <= 0 || $name === '') {
    echo 'Invalid input';
    exit();
}

// Prevent duplicate category names
$check = mysqli_query($conn, "SELECT id FROM categories WHERE name='$name' AND id<>$id");
if (mysqli_num_rows($check) > 0) {
    echo 'Category already exists';
    exit();
}

if (mysqli_query($conn, "UPDATE categories SET name='$name' WHERE id=$id")) {
    echo 'success';
} else {
    echo 'Failed to update category';
}
