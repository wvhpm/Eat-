<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "beverages_shop";

$conn = mysqli_connect($host, $user, $pass, $db);
mysqli_set_charset($conn, "utf8");
?>