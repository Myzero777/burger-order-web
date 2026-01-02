<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZE-BERGER</title>

    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f7f7f7;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background: #ffffff;
            padding: 30px;
            width: 360px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #e67e22;
            letter-spacing: 1px;
        }

        label {
            font-size: 14px;
            color: #555;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin: 6px 0 15px 0;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 14px;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #e67e22;
        }

        input[type="submit"] {
            background: #e67e22;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            margin-top: 10px;
            transition: 0.3s;
        }

        input[type="submit"]:hover {
            background: #d35400;
        }
       
            textarea {
        width: 100%;
        padding: 10px;
        border-radius: 10px;
        border: 1px solid #ddd;
        resize: none;
        font-family: Arial;
        margin-bottom: 15px;
    }


        .footer {
            text-align: center;
            font-size: 12px;
            color: #aaa;
            margin-top: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>🍔 ZE-BERGER</h2>

    

    <form action="second.php" method="post">

        <label for="nickname">Nick-name</label>
        <input type="text" id="nickname" name="nickname" required>

        <label for="quantity">จำนวนเบอร์เกอร์</label>
        <input type="number" id="quantity" name="quantity" min="1" value="1" required>

        <label for="Meattype">Meat type</label>
        <select id="Meattype" name="Meattype">
            <option value="no">no</option>
            <option value="beef">Beef</option>
            <option value="chicken">Chicken</option>
            <option value="veggie">Veggie</option>
        </select>

        <label for="sauce">Sauce</label>
        <select id="sauce" name="sauce">
            <option value="no">no</option>
            <option value="ketchup">Ketchup</option>
            <option value="mustard">Mustard</option>
            <option value="mayo">Mayo</option>
        </select>

        <label for="topping">Extra Topping</label>
        <select id="topping" name="topping">
            <option value="no">no</option>
            <option value="egg">ไข่ดาว</option>
            <option value="bacon">เบคอน</option>
            <option value="ham">แฮม</option>
        </select>

        <label for="cheese">Cheese</label>
        <select id="cheese" name="cheese">
            <option value="no">no</option>
            <option value="cheddar">เชดดาร์</option>
            <option value="american">อเมริกันชีส</option>
            <option value="swiss">สวิสชีส</option>
        </select>

        <label for="note">สิ่งที่ต้องการเพิ่มเติม</label>
        <textarea id="note" name="note" rows="3" 
            placeholder="เช่น ไม่ใส่ผัก / ซอสแยก / ปิ้งสุกมาก"></textarea>


        <input type="submit" value="Submit Order">
    </form>

    <div class="footer">
        © ZE-BERGER
    </div>
</div>

</body>
</html>
