<?php
//admin\category_save.php
include('../config/db.php');
$name = $_POST['name'];
mysqli_query($conn, "INSERT INTO categories(name) VALUES('$name')");
header("Location: categories.php");
