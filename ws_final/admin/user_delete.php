<?php
//admin\user_delete.php
include('../config/db.php');
session_start();

// Only allow admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Get the user ID from URL
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Prevent admin from deleting themselves
    if ($id == $_SESSION['user']['id']) {
        $_SESSION['error'] = "You cannot delete your own account.";
        header("Location: users.php");
        exit();
    }

    // Delete user
    $delete = mysqli_query($conn, "DELETE FROM users WHERE id=$id");

    if ($delete) {
        $_SESSION['success'] = "User deleted successfully.";
    } else {
        $_SESSION['error'] = "Failed to delete user.";
    }
}

header("Location: users.php");
exit();
