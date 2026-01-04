<?php
//auth\login_save.php
include('../config/db.php');
session_start();

/* Get form data */
$email    = $_POST['email'];
$password = $_POST['password'];

/* Query user */
$sql = "SELECT * FROM users 
        WHERE username = '$email' 
        AND password = MD5('$password')
        AND status = 'active'";

$result = mysqli_query($conn, $sql);

/* Check if account exists */
if (mysqli_num_rows($result) > 0) {

    $user = mysqli_fetch_assoc($result);

    /* Store user session */
    $_SESSION['user'] = $user;

    /* Redirect based on role */
    if ($user['role'] == 'admin') {
        header("Location: ../admin/dashboard.php");
        exit();
    } elseif ($user['role'] == 'cashier') {
        header("Location: ../cashier/dashboard.php");
        exit();
    } else {
        // fallback
        header("Location: login.php?error=role");
        exit();
    }
} else {
    /* Invalid login */
    header("Location: login.php?error=invalid");
    exit();
}
