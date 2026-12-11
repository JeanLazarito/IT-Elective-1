<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Exercises</title>
</head>

<body>
    <h1>PHP Exercise 2.1</h1>
    <form action="" method="post">
        <label>Y<sub>2</sub></label>
        <input type="text" name="y2" placeholder="0" required>
        <label>Y<sub>1</sub></label>
        <input type="text" name="y1" placeholder="0" required><br><br>

        <label>X<sub>2</sub></label>
        <input type="text" name="x2" placeholder="0" required>
        <label>X<sub>1</sub></label>
        <input type="text" name="x1" placeholder="0" required><br><br>

        <input type="submit" name="btnCompute" value="Compute"><br><br>

        <?php
        if (isset($_POST['btnCompute'])) {
            $y2 = $_POST['y2'];
            $y1 = $_POST['y1'];
            $x2 = $_POST['x2'];
            $x1 = $_POST['x1'];
            if (!is_numeric($y2) || (!is_numeric($y1)) || (!is_numeric($x2)) || (!is_numeric($x1))) {
                echo "Please enter a valid number.";
            } else if ($x2 - $x1 == 0) {
                echo "Cannot divide by zero: Slope undefined.";
            } else {
                $slope = ($y2 - $y1) / ($x2 - $x1);
                echo "Slope: {$slope}";
            }
        } else {
            echo "Slope: 0";
        }
        ?>
    </form>
</body>

</html>