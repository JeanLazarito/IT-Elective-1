<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Exercises</title>
</head>

<body>
    <h1>PHP Exercise 2.7</h1>
    <form action="" method="post">
        <?php
        if (isset($_POST['output'])) {
            $output = $_POST['output'];
        } else {
            $output = 0;
        }
        if (isset($_POST['btn--'])) {
            $output--;
        } else if (isset($_POST['btn++'])) {
            $output++;
        }
        ?>
        <input type="submit" value="--" name="btn--">
        <input type="text" name="output" value="<?php echo $output; ?>" readonly>
        <input type="submit" value="++" name="btn++">
    </form>
</body>

</html>