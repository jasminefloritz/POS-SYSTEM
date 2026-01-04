<?php
//admin\category_delete.php
include('../config/db.php');

// SOFT DELETE CATEGORY
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "UPDATE categories SET is_active = 0 WHERE id=$id");
    header("Location: categories.php?msg=Category+deleted");
    exit();
}
