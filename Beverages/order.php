<?php
// 数据库连接
$host = "localhost";
$user = "root";
$pass = "";
$db   = "beverages_shop";

$conn = mysqli_connect($host, $user, $pass, $db);
mysqli_set_charset($conn, "utf8");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Orders - Beverages Shop</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .order-card {
            background: white;
            padding: 25px;
            margin: 20px auto;
            border-radius: 15px;
            max-width: 700px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .store-info {
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
            margin-bottom: 15px;
            color: #555;
        }
        .customer-info {
            margin: 15px 0;
            line-height: 1.6;
        }
        .items-list {
            margin: 15px 0;
            padding-left: 20px;
        }
        .total-price {
            font-size: 18px;
            font-weight: bold;
            color: #c96a0f;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px dashed #eee;
        }
        .back-btn {
            display: block;
            width: 200px;
            margin: 30px auto;
            padding: 12px;
            background: #87CEEB;
            color: white;
            text-align: center;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <header>
        <h1>My Order History</h1>
        <p>Beverages Shop - Order Details</p>
    </header>

    <a href="beverages.html" class="back-btn">← Back to Shop</a>

    <?php
    $result = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
    
    while($row = mysqli_fetch_assoc($result)) {
        $items = json_decode($row['items'], true);
    ?>

    <div class="order-card">
        <!-- 商家信息 Store Info -->
        <div class="store-info">
            <strong>Store:</strong> Beverages Shop<br>
            <strong>Address:</strong> 123 Drink Street, City CA<br>
            <strong>Phone:</strong> +1 (234) 567-8901<br>
            <strong>Order Time:</strong> <?php echo $row['created_at']; ?>
        </div>

        <!-- 顾客信息 Customer Info -->
        <div class="customer-info">
            <h3>Customer Information</h3>
            <p><strong>Name:</strong> <?php echo $row['name']; ?></p>
            <p><strong>Phone:</strong> <?php echo $row['phone']; ?></p>
            <p><strong>Delivery Address:</strong> <?php echo $row['address']; ?></p>
        </div>

        <!-- 购买的商品 Ordered Items -->
        <div>
            <h3>Your Ordered Items</h3>
            <div class="items-list">
                <?php foreach($items as $item) { ?>
                    <p>
                        <?php echo $item['name']; ?> 
                        × <?php echo $item['num']; ?> 
                        = $<?php echo number_format($item['price'] * $item['num'], 2); ?>
                    </p>
                <?php } ?>
            </div>
        </div>

        <!-- 总花费 Total Price -->
        <div class="total-price">
            Total Amount Paid: $<?php echo $row['total']; ?>
        </div>
    </div>

    <?php } ?>
</div>

</body>
</html>