<?php
session_start();
date_default_timezone_set('Asia/Bangkok');


if (!isset($_SESSION['nickname'], $_SESSION['quantity'], $_SESSION['Meattype'])) {
    header("Location: first.php");
    exit;
}

function e($str) {
    return htmlspecialchars($str ?? '-', ENT_QUOTES, 'UTF-8');
}


$base_price = 50;

$meat_prices = [
    "no"      => 0,
    "beef"    => 40,
    "chicken" => 30,
    "veggie"  => 20
];

$topping_prices = [
    "no"    => 0,
    "egg"   => 10,
    "bacon" => 15,
    "ham"   => 12
];

$cheese_prices = [
    "no"         => 0,
    "cheddar"   => 10,
    "american"  => 10,
    "swiss"     => 15
];





$meat_price    = $meat_prices[$_SESSION['Meattype']] ?? 0;
$topping_price = $topping_prices[$_SESSION['topping']] ?? 0;
$cheese_price  = $cheese_prices[$_SESSION['cheese']] ?? 0;

$price_per_burger = $base_price + $meat_price + $topping_price + $cheese_price;
$quantity = (int)$_SESSION['quantity'];
$total = $price_per_burger * $quantity;
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ใบเสร็จการสั่งซื้อ</title>
    <style>
        body {
            background: #f4f6f8;
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        .receipt {
            max-width: 420px;
            margin: 40px auto;
            background: #fff;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 6px 18px rgba(0,0,0,.15);
        }
        h2 {
            text-align: center;
            color: #e67e22;
            margin-bottom: 20px;
        }
        p {
            margin: 8px 0;
        }
        .line {
            border-bottom: 1px dashed #ccc;
            margin: 15px 0;
        }
        .total {
            font-size: 22px;
            font-weight: bold;
            text-align: right;
            color: #27ae60;
        }
        .back {
            display: block;
            margin-top: 20px;
            text-align: center;
            background: #333;
            color: #fff;
            padding: 10px;
            border-radius: 10px;
            text-decoration: none;
        }
        .back:hover {
            background: #555;
        }
    </style>
</head>
<body>

<div class="receipt">
    <h2>🧾 ใบเสร็จรับเงิน</h2>
<p>วันที่–เวลา: <?= e($_SESSION['order_time']) ?></p>
<hr>

    <p><b>ลูกค้า:</b> <?= e($_SESSION['nickname']); ?></p>
    <p><b>เนื้อ:</b> <?= e($_SESSION['Meattype']); ?></p>
    <p><b>ซอส:</b> <?= e($_SESSION['sauce']); ?></p>
    <p><b>ท็อปปิ้ง:</b> <?= e($_SESSION['topping']); ?></p>
    <p><b>ชีส:</b> <?= e($_SESSION['cheese']); ?></p>

    <p><b>หมายเหตุ:</b><br>
        <?= nl2br(e($_SESSION['note'])); ?>
    </p>

    <div class="line"></div>

    <p><b>จำนวน:</b> <?= $quantity; ?> ชิ้น</p>
    <p><b>ราคาต่อชิ้น:</b> <?= $price_per_burger; ?> บาท</p>

    <div class="line"></div>

    <p class="total">รวม <?= $total; ?> บาท</p>
    <button onclick="window.print()">🖨 พิมพ์ใบเสร็จ</button>

    
</div>

</body>
</html>
