<?php
session_start();
include "dbconnect.php";
$data = json_decode(file_get_contents("php://input"), true);

$user_id = 1;
$name = $data["name"];
$phone = $data["phone"];
$addr = $data["addr"];
$items = json_encode($data["items"]);
$total = $data["total"];

$sql = "INSERT INTO orders(user_id,customer_name,customer_phone,customer_address,order_items,total) VALUES(?,?,?,?,?,?)";
$stmt = mysqli_prepare($conn,$sql);
mysqli_stmt_bind_param($stmt,"issssd",$user_id,$name,$phone,$addr,$items,$total);
mysqli_stmt_execute($stmt);
echo "success";
?>