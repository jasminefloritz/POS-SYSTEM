<?php
//admin\user_save.php
include('../config/db.php');

$u = $_POST['username'];
$p = md5($_POST['password']);
$r = $_POST['role'];

mysqli_query($conn, "INSERT INTO users(username,password,role,status)
VALUES('$u','$p','$r','active')");

header("Location: users.php");
