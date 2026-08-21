<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>PHP Exercise 2.4</h1>
    <form action="" method="post">
        <?php
        $fahrenheit = "";
        $result = "";
        if (isset($_POST['btnConvert'])) {
            $fahrenheit = $_POST['fahrenheit'];
            if (!is_numeric($fahrenheit)) {
                $result = "Please enter a valid number.";
            } else {
                $formula = ($fahrenheit - 32) * 5 / 9;
                $result = number_format($formula, 2);
            }
        }
        ?>

        <label for="fahrenheit">Fahrenheit:</label>
        <input type="text" name="fahrenheit" value="<?php echo $fahrenheit; ?>" required> =

        <input type="text" name="celcius" value="<?php echo $result; ?>" readonly>
        <label for="celcius">Celcius</label><br><br>

        <input type="submit" name="btnConvert" value="Convert">
    </form>
</body>

</html>