<?php
session_start();

function e($str) {
    return htmlspecialchars($str ?? '-', ENT_QUOTES, 'UTF-8');
}

$_SESSION['nickname'] = $_POST['nickname'];
$_SESSION['quantity'] = $_POST['quantity'];
$_SESSION['Meattype'] = $_POST['Meattype'];
$_SESSION['sauce']    = $_POST['sauce'];
$_SESSION['topping'] = $_POST['topping'];
$_SESSION['cheese']  = $_POST['cheese'];
$_SESSION['note']    = $_POST['note'];

$_SESSION['order_time'] = date('d/m/Y H:i:s');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Detail</title>
    <style>
        body {
            font-family: Arial;
            background: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .box {
            background: white;
            padding: 25px;
            width: 350px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.3);
        }
        h2 {
            text-align: center;
            color: #e67e22;
        }
        .item {
            margin: 10px 0;
        }
        .btn {
            display: block;
            margin-top: 15px;
            padding: 10px;
            text-align: center;
            text-decoration: none;
            border-radius: 10px;
            color: white;
        }
        .confirm {
            background: #3498db;
        }
        .reset {
            background: #e74c3c;
        }
    </style>
</head>
<body>
<form action="receipt.php" method="post">
<div class="box">
    <h2>🍔 Order Detail</h2>

    <div class="item"><b>Nick-name:</b> <?= e($_SESSION['nickname']); ?></div>
    <div class="item"><b>Meat:</b> <?= e($_SESSION['Meattype']); ?></div>
    <div class="item"><b>Sauce:</b> <?= e($_SESSION['sauce']); ?></div>
    <div class="item"><b>Topping:</b> <?= e($_SESSION['topping']); ?></div>
    <div class="item"><b>Cheese:</b> <?= e($_SESSION['cheese']); ?></div>
    <div class="item"><b>Note:</b><br><?= nl2br(e($_SESSION['note'])); ?></div>
    <div class="item"><b>Quantity:</b> <?= (int)$_SESSION['quantity']; ?> ชิ้น</div>

   
    <button type="submit" class="btn confirm">ยืนยันการสั่งซื้อ</button>


   
    <a href="first.php" class="btn reset"> สั่งใหม่</a>

    </form>
</div>

</body>
</html>
