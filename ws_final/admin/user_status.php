<?php
//admin\user_save.php
include('../config/db.php');

$id = $_GET['id'];
mysqli_query($conn, "
UPDATE users 
SET status=IF(status='active','inactive','active')
WHERE id=$id
");

header("Location: users.php");
