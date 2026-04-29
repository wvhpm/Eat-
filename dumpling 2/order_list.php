<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Orders</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .box { border: 1px solid #ccc; padding: 15px; border-radius: 8px; margin: 10px 0; }
    </style>
</head>
<body>
    <h2>My Orders</h2>
    <a href="index.html">← Back to Shop</a>
    <hr>

    <div class="box">
        <h3>Customer Information</h3>
        <p id="customer"></p>
    </div>

    <div class="box">
        <h3>Order Items</h3>
        <ul id="items"></ul>
        <p><strong>Total: $<span id="total"></span></strong></p>
        <p>Order Time: <span id="time"></span></p>
    </div>

    <div class="box">
        <h3>Shop Information</h3>
        <p>🏠 Shop: Best Dumpling House</p>
        <p>📞 Tel: 123-456-7890</p>
        <p>📍 Address: Food Street 123</p>
    </div>

<script>
    // 读取 localStorage 里的订单信息
    let order = JSON.parse(localStorage.getItem("lastOrder") || "{}");
    if (!order.customer) {
        document.querySelector("body").innerHTML += "<p style='color:red;'>No order found, please place an order first.</p>";
    } else {
        // 顾客信息
        document.getElementById("customer").innerHTML = 
            "Name: " + order.customer.name + "<br>" +
            "Phone: " + order.customer.phone + "<br>" +
            "Address: " + order.customer.addr;

        // 订单商品
        let list = "";
        order.items.forEach(i=>{
            list += "<li>" + i.name + " × " + i.num + " = $" + (i.price*i.num).toFixed(2) + "</li>";
        });
        document.getElementById("items").innerHTML = list;

        document.getElementById("total").innerText = order.total;
        document.getElementById("time").innerText = order.time;
    }
</script>
</body>
</html>