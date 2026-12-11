<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Exercises</title>
</head>

<body>
    <h1>PHP Exercise 2.2</h1>
    <form action="" method="post">
        <label>Num1:</label>
        <input type="text" name="num1" placeholder="0" required><br><br>

        <label>Num2:</label>
        <input type=" text" name="num2" placeholder="0" required><br><br>

            <input type="submit" name="btn" value="Add">&nbsp;
            <input type="submit" name="btn" value="Subtract">&nbsp;
            <input type="submit" name="btn" value="Multiply">&nbsp;
            <input type="submit" name="btn" value="Divide"><br><br>
            <?php
            $result = 0;
            if (isset($_POST['btn'])) {
                if (!is_numeric($_POST['num1']) || !is_numeric($_POST['num2'])) {
                    $result = "Please enter a valid number.";
                } else {
                    $btn = $_POST['btn'];
                    $num1 = $_POST['num1'];
                    $num2 = $_POST['num2'];
                    switch ($btn) {
                        case "Add":
                            $result = $num1 + $num2;
                            break;
                        case "Subtract":
                            $result = $num1 - $num2;
                            break;
                        case "Multiply":
                            $result = $num1 * $num2;
                            break;
                        case "Divide":
                            if ($num2 == 0) {
                                $result = "Cannot divide by zero.";
                            } else {
                                $result = $num1 / $num2;
                            }
                            break;
                    }
                }
            }
            ?>
            <label>Result:</label>
            <input type="text" name="result" value="<?php echo $result; ?>" readonly>
    </form>

</body>

</html>