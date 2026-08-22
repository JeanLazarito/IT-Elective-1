<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Excercises</title>
</head>

<body>
    <h1>PHP Exercise 3.2<br>PHP PC Shop</h1>
    <form action="" method="post">
        <?php
        $raw_total = 0;

        if (isset($_POST['btnCompute'])) {
            if (isset($_POST['processor'])) {
                $raw_total += $_POST['processor'];
            }
            if (isset($_POST['ram'])) {
                $raw_total += $_POST['ram'];
            }
            if (isset($_POST['gamingKeyboard'])) {
                $raw_total += $_POST['gamingKeyboard'];
            }
            if (isset($_POST['gamingMouse'])) {
                $raw_total += $_POST['gamingMouse'];
            }
            if (isset($_POST['gamingHeadset'])) {
                $raw_total += $_POST['gamingHeadset'];
            }

            $total = number_format($raw_total, 2);
        } else {
            $total = 0;
        }
        ?>

        <!-- Processor -->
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
                <label style="font-weight: bolder;">Processor</label>
                <label><input type="radio" name="processor" value="15000"> Intel i7</label>
                <label><input type="radio" name="processor" value="13000"> Intel i5</label>
                <label><input type="radio" name="processor" value="10000"> Intel i3</label>
            </div>
            <div>
                <br><label><input type="radio" name="processor" value="8000" id="quad"> Intel Quad Core</label>
                <label><input type="radio" name="processor" value="6000" id="dual"> Intel Dual Core</label>
            </div>
        </div>

        <!-- RAM -->

        <div class="column-container">
            <div>
                <label style="font-weight: bolder;">RAM</label>
                <label><input type="radio" name="ram" value="10000" id="16gb">16 GB</label>
                <label"> <input type="radio" name="ram" value="8000" id="8gb">8 GB</label>
            </div>
            <div>
                <br><label> <input type="radio" name="ram" value="4000" id="4gb">4 GB</label>
                <label><input type="radio" name="ram" value="2000" id="2gb">2 GB</label>
            </div>
        </div>

        <!-- Accessories -->
        <label style="font-weight: bolder;">Accessories</label><br>

        <input type="checkbox" name="gamingKeyboard" value="3000" id="keyboard">
        <label for="keyboard">Gaming Keyboard</label><br>

        <input type="checkbox" name="gamingMouse" value="2000" id="mouse">
        <label for="mouse">Gaming Mouse</label><br>

        <input type="checkbox" name="gamingHeadset" value="3500" id="headset">
        <label for="headset">Gaming Headset</label><br><br>

        <!-- btnCompute & Total -->
        <input type="submit" name="btnCompute" value="Compute"><br><br>

        <label>Total:</label>
        <input type="text" name="total" value="<?= $total; ?>" readonly>
    </form>
</body>

</html>