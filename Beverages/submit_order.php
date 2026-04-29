<?php
include "db.php";
$data = json_decode(file_get_contents("php://input"), true);

$name = $data['name'];
$phone = $data['phone'];
$addr = $data['addr'];
$items = json_encode($data['items']);
$total = $data['total'];

$sql = "INSERT INTO orders (name, phone, address, items, total)
        VALUES ('$name','$phone','$addr','$items','$total')";

mysqli_query($conn, $sql);
echo "success";
?>