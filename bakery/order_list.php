<?php
session_start();
if(!isset($_SESSION["user"])){ header("Location: login.php"); exit; }
?>
<link rel="stylesheet" href="style.php">
<div class="container">
    <header><h1>My Order</h1></header>
    <div class="order-page">
        <div id="customerInfo"></div><hr>
        <div id="orderItems"></div><hr>
        <div id="shopInfo"></div>
        <a href="index.html" class="back-btn">Back</a>
    </div>
</div>
<script>
let o = JSON.parse(localStorage.getItem("lastOrder")||"{}");
if(!o.customer){ document.write("<p style='text-align:center'>No order</p>"); }
else {
    document.getElementById("customerInfo").innerHTML = `<h3>Customer</h3><p>Name: ${o.customer.name}</p><p>Phone: ${o.customer.phone}</p><p>Address: ${o.customer.addr}</p><p>Time: ${o.time}</p>`;
    let items = "<h3>Items</h3>";
    o.items.forEach(i=>{ items+=`<p>${i.name} ×${i.num} — $${(i.price*i.num).toFixed(2)}</p>`; });
    items+=`<p style='font-weight:bold;color:#c65c39'>Total: $${o.total}</p>`;
    document.getElementById("orderItems").innerHTML = items;
    document.getElementById("shopInfo").innerHTML = `<h3>Shop</h3><p>Sweet Bakery</p><p>987-654-3210</p><p>Bakery Street 123</p>`;
}
</script>