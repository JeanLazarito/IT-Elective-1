<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Exercises</title>
</head>

<body>
    <h1>PHP Exercise 3.3<br>PHP PIZZA Shop</h1>
    <form action="" method="post">
        <?php

        $raw_price = 0;
        $qty = 0;
        $raw_toppings = 0;
        $raw_total = 0;
        if (isset($_POST['btnCompute'])) {
            if (isset($_POST['pizza'])) {
                $raw_total += $_POST['pizza'];
                $raw_price += $_POST['pizza'];
            }
            if (isset($_POST['size'])) {
                $raw_total += $_POST['size'];
                $raw_price += $_POST['size'];
            }

            if (isset($_POST['cheese'])) {
                $raw_total += $_POST['cheese'];
                $raw_toppings += $_POST['cheese'];
            }
            if (isset($_POST['pepper'])) {
                $raw_total += $_POST['pepper'];
                $raw_toppings += $_POST['pepper'];
            }
            if (isset($_POST['ham'])) {
                $raw_total += $_POST['ham'];
                $raw_toppings += $_POST['ham'];
            }
            if (isset($_POST['pineapple'])) {
                $raw_total += $_POST['pineapple'];
                $raw_toppings += $_POST['pineapple'];
            }
            if (isset($_POST['groundBeef'])) {
                $raw_total += $_POST['groundBeef'];
                $raw_toppings += $_POST['groundBeef'];
            }
            if (isset($_POST['qty'])) {
                $raw_total *= ($_POST['qty']);
                $qty = $_POST['qty'];
            }

            $price = number_format($raw_price, 2);
            $io_toppings = number_format($raw_toppings, 2);
            $total = number_format($raw_total, 2);
        } else {
            $price = "";
            $qty = "";
            $io_toppings = "";
            $total = "";
        }
        ?>
        <style>
            .column-container {
                display: flex;
                gap: 60px;
            }

            .column-container div {
                display: flex;
                flex-direction: column;
                gap: 2px;
            }
        </style>
        <div class="column-container">
            <div>
                <label style="font-weight: bolder;">Pizza</label>
                <label><input type="radio" name="pizza" value="100" required>Hawaiian</label>
                <label><input type="radio" name="pizza" value="150" required>Ham & Cheese</label>
                <label><input type="radio" name="pizza" value="200" required>Beef Supreme</label>
                <label><input type="radio" name="pizza" value="250" required>Cheese Supreme</label><br>

                <label style="font-weight: bolder;">Size</label>
                <label><input type="radio" name="size" value="0" required>Solo</label>
                <label><input type="radio" name="size" value="50" required>Double</label>
                <label><input type="radio" name="size" value="70" required>Family</label>
                <label><input type="radio" name="size" value="90" required>Barkada</label>
            </div>
            <div>
                <label style="font-weight: bolder;">Extra Topping</label>
                <label><input type="checkbox" name="cheese" value="10">Cheese</label>
                <label><input type="checkbox" name="pepper" value="15">Pepper</label>
                <label><input type="checkbox" name="ham" value="27">Ham</label>
                <label><input type="checkbox" name="pineapple" value="25">Pineapple</label>
                <label><input type="checkbox" name="groundBeef" value="30">Ground Beef</label><br>

                <label style="font-weight: bolder;">Quantity</label>
                <input type="number" name="qty" min="1">
            </div>
            <div>
                <input type="submit" name="btnCompute" value="Compute">

                <label>Price:</label>
                <input type="text" name="price" value="<?= $price; ?>" readonly>

                <label>Quantity:</label>
                <input type="text" name="quantity" value="<?= $qty; ?>" readonly>

                <label>Toppings:</label>
                <input type="text" name="io_toppings" value="<?= $io_toppings; ?>" readonly>

                <label>TOTAL:</label>
                <input type="text" name="total" value="<?= $total; ?>" readonly>
            </div>
        </div>
    </form>
</body>

</html>