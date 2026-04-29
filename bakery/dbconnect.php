<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "bakery_shop";

$conn = mysqli_connect($host, $user, $pass, $db);
mysqli_set_charset($conn, "utf8");
?>