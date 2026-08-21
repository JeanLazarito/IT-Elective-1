<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>PHP Exercise 2.3</h1>
    <form action="" method="post">
        <?php
        $celcius = "";
        $result = "";
        if (isset($_POST['btnConvert'])) {
            $celcius = $_POST['celcius'];
            if (!is_numeric($celcius)) {
                $result  = "Please enter a valid number.";
            } else {
                $formula = ($celcius) * 9 / 5 + 32;
                $result = number_format($formula,2);
            }
        }
        ?>
        <label for="celcius">Celcius:</label>
        <input type="text" name="celcius" value="<?php echo $celcius; ?>" required> =

        <input type="text" name="fahrenheit" value="<?php echo $result; ?>" readonly>
        <label for="fahrenheit">Fahrenheit</label><br><br>

        <input type="submit" name="btnConvert" value="Convert">
    </form>

</body>

</html>