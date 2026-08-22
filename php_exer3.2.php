<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>PHP Exercise 3.2 <br> PHP PC Shop</h1>
    <form action="" method="post">
        <?php
        if(isset($_POST['btnCompute'])){
            
        }
        ?>
        <!-- Processor -->
        <label for="processor" style="font-weight: bolder;">Processor</label><br>

        <label for="intel_i7"><input type="radio" name="processor" value="15000">Intel i7</label>&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;
        <label for="intel_iquad_core"><input type="radio" name="processor" value="8000">Intel Quad Core</label><br>

        <input type="radio" value="13000" name="processor" require_once><label for="intel_i5">Intel i5</label>&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;
        <input type="radio" value="6000" name="processor" require_once><label for="intel_i5">Intel Dual Core</label><br>

        <input type="radio" value="10000" name="processor" require_once>
        <label for="intel_i3">Intel i3</label><br><br>


        <!-- RAM -->
        <label for="ram" style="font-weight: bolder;">RAM</label><br>

        <input type="radio" name="16gb" value="10000" require_once><label for="16gb">16 GB</label>&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;
        <input type="radio" name="4gb" value="4000" require_once><label for="4gb">4 GB</label><br>

        <input type="radio" name="8gb" value="8000" require_once><label for="8gb">8 GB</label>&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;
        <input type="radio" name="2gb" value="2000" require_once><label for="4gb">2 GB</label><br><br>

        <!-- Accessories -->
        <label for="accessories" style="font-weight: bolder;">Accessories</label><br>

        <input type="checkbox" name="gamingKeyboard" value="3000" require_once>
        <label for="gamingKeyboard">Gaming Keyboard</label><br>

        <input type="checkbox" name="gamingMouse" value="2000" require_once>
        <label for="gamingMouse">Gaming Mouse</label><br>

        <input type="checkbox" name="gamingHeadset" value="3500" require_once>
        <label for="gamingHeadset">Gaming Headset</label><br><br>

        <!-- btnCompute & Total -->
        <input type="submit" name="btnCompute" value="Compute"><br>

        <label for="total">Total:</label>
        <input type="text" name="total" <?= $total; ?> readonly>
    </form>

</body>

</html>