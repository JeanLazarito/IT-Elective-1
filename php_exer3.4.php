<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>PHP Exercise 3.4</h1>
    <form action="" method="post">
        <label>Username:</label>
        <input type="text" name="username" required><br><br>

        <label>Password:</label>
        <input type="password" name="password" required><br><br>

        <input type="submit" name="login" value="Log in">&nbsp;
        <input type="reset" name="cancel" value="Cancel"><br>

        <?php
        $credential1 = ['Jdelacruz', '123456'];
        $credential2 = ['RoseT', '12345trewq'];
        $credential3 = ['jChua', 'James'];

        if (isset($_POST['login'])) {
            $inputs = [$_POST['username'], $_POST['password']];
            if ($inputs === $credential1) {
                echo "Welcome: Juan Dela Cruz";
            } else if ($inputs === $credential2) {
                echo "Welcome: Rose Tan";
            } else if ($inputs === $credential3) {
                echo "Welcome: James Chua";
            } else {
                echo "Invalid Username or Password.";
            }
        }
        ?>
    </form>
</body>

</html>