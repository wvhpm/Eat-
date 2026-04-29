<?php
// style.php
$imagePath = '饮品/';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beverages Shop</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        body {
            background: #f0fcff;
            padding-bottom: 130px;
        }
        .header {
            background: #87CEEB;
            color: #fff;
            padding: 22px;
            text-align: center;
        }
        .shop-info {
            background: white;
            padding: 16px;
            margin: 12px;
            border-radius: 14px;
            box-shadow: 0 2px 8px rgba(135, 206, 235, 0.2);
        }
        .category {
            margin: 24px 16px;
        }
        .category h3 {
            color: #4682B4;
            margin-bottom: 12px;
            padding-left: 10px;
            border-left: 4px solid #87CEEB;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 16px;
        }
        .drink-card {
            background: white;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(135, 206, 235, 0.15);
        }
        .drink-card img {
            width: 100%;
            height: 130px;
            object-fit: cover;
        }
        .drink-info {
            padding: 10px;
        }
        .drink-name {
            font-weight: bold;
            font-size: 14px;
        }
        .drink-price {
            color: #4682B4;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="header">
    <h2>Beverages Shop</h2>
</div>

<div class="shop-info">
    <p>Phone: +1 (234) 567-8901</p>
    <p>Open: 10:00 - 23:00</p>
</div>

<!-- Coffee -->
<div class="category">
    <h3>Coffee</h3>
    <div class="grid">
        <div class="drink-card">
            <img src="<?php echo $imagePath; ?>1777276716113.JPG" alt="">
            <div class="drink-info">
                <div class="drink-name">Iced Latte</div>
                <div class="drink-price">$4.99</div>
            </div>
        </div>
        <div class="drink-card">
            <img src="<?php echo $imagePath; ?>1777278063915.JPG" alt="">
            <div class="drink-info">
                <div class="drink-name">Iced Americano</div>
                <div class="drink-price">$3.99</div>
            </div>
        </div>
        <div class="drink-card">
            <img src="<?php echo $imagePath; ?>1777278319040.JPG" alt="">
            <div class="drink-info">
                <div class="drink-name">Iced Mocha</div>
                <div class="drink-price">$5.49</div>
            </div>
        </div>
        <div class="drink-card">
            <img src="<?php echo $imagePath; ?>IMG_3255.jpg" alt="">
            <div class="drink-info">
                <div class="drink-name">Caramel Macchiato</div>
                <div class="drink-price">$5.29</div>
            </div>
        </div>
    </div>
</div>

<!-- Milk Tea -->
<div class="category">
    <h3>Milk Tea</h3>
    <div class="grid">
        <div class="drink-card">
            <img src="<?php echo $imagePath; ?>IMG_3257.JPG" alt="">
            <div class="drink-info">
                <div class="drink-name">Classic Milk Tea</div>
                <div class="drink-price">$4.59</div>
            </div>
        </div>
        <div class="drink-card">
            <img src="<?php echo $imagePath; ?>IMG_3258.JPG" alt="">
            <div class="drink-info">
                <div class="drink-name">Taro Milk Tea</div>
                <div class="drink-price">$5.19</div>
            </div>
        </div>
        <div class="drink-card">
            <img src="<?php echo $imagePath; ?>IMG_3260.JPG" alt="">
            <div class="drink-info">
                <div class="drink-name">Matcha Milk Tea</div>
                <div class="drink-price">$5.39</div>
            </div>
        </div>
        <div class="drink-card">
            <img src="<?php echo $imagePath; ?>IMG_3262.JPG" alt="">
            <div class="drink-info">
                <div class="drink-name">Oolong Milk Tea</div>
                <div class="drink-price">$4.89</div>
            </div>
        </div>
    </div>
</div>

<!-- Fruit Tea -->
<div class="category">
    <h3>Fruit Tea</h3>
    <div class="grid">
        <div class="drink-card">
            <img src="<?php echo $imagePath; ?>IMG_3264.JPG" alt="">
            <div class="drink-info">
                <div class="drink-name">Peach Fruit Tea</div>
                <div class="drink-price">$4.89</div>
            </div>
        </div>
        <div class="drink-card">
            <img src="<?php echo $imagePath; ?>IMG_3265.JPG" alt="">
            <div class="drink-info">
                <div class="drink-name">Lemon Green Tea</div>
                <div class="drink-price">$4.29</div>
            </div>
        </div>
        <div class="drink-card">
            <img src="<?php echo $imagePath; ?>IMG_3266.JPG" alt="">
            <div class="drink-info">
                <div class="drink-name">Mango Fruit Tea</div>
                <div class="drink-price">$5.19</div>
            </div>
        </div>
        <div class="drink-card">
            <img src="<?php echo $imagePath; ?>IMG_3267.JPG" alt="">
            <div class="drink-info">
                <div class="drink-name">Strawberry Tea</div>
                <div class="drink-price">$4.99</div>
            </div>
        </div>
    </div>
</div>

<!-- Smoothie -->
<div class="category">
    <h3>Smoothie</h3>
    <div class="grid">
        <div class="drink-card">
            <img src="<?php echo $imagePath; ?>IMG_3268.JPG" alt="">
            <div class="drink-info">
                <div class="drink-name">Mango Smoothie</div>
                <div class="drink-price">$5.49</div>
            </div>
        </div>
        <div class="drink-card">
            <img src="<?php echo $imagePath; ?>IMG_3270.JPG" alt="">
            <div class="drink-info">
                <div class="drink-name">Strawberry Smoothie</div>
                <div class="drink-price">$5.39</div>
            </div>
        </div>
        <div class="drink-card">
            <img src="<?php echo $imagePath; ?>IMG_3271.JPG" alt="">
            <div class="drink-info">
                <div class="drink-name">Banana Smoothie</div>
                <div class="drink-price">$4.99</div>
            </div>
        </div>
        <div class="drink-card">
            <img src="<?php echo $imagePath; ?>IMG_3272.JPG" alt="">
            <div class="drink-info">
                <div class="drink-name">Avocado Smoothie</div>
                <div class="drink-price">$5.79</div>
            </div>
        </div>
    </div>
</div>

</body>
</html>