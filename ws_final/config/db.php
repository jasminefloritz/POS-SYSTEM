<?php
//config\db.php
$host = "localhost";
$user = "root";
$pass = "";
$db = "ws_final";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
