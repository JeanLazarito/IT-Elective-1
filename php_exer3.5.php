<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Exercises</title>
</head>

<body>
    <h1>PHP Exercise 3.5</h1>
    <form action="" method="post">
        <label>Book Section:</label>
        <select name="books" required>
            <option value="" disabled selected>Select Section</option>
            <option value="java">Java Books</option>
            <option value="c++">C++ Books</option>
            <option value="vbb">Visual Basic Books</option>
            <option value="fiction">Fiction</option>
            <option value="period">Periodicals</option>
        </select>
        <input type="submit" name="btnDisplay" value="Display"><br><br>

        <?php
        if (isset($_POST['btnDisplay'])) {
            $books = $_POST['books'];
            if ($books == 'java') {
                echo "
                    - Introduction to Java<br>
                    - Visually Java<br>
                    - Java and Data Structures<br>
                    - O'Reilly Presents Java<br>
                    - Java for Dummies<br>
                ";
            } else if ($books == 'c++') {
                echo "
                    - C++ by Dissection<br>
                    - Learn C++ in 24 hrs.<br>
                    - C++ in a Nutshell<br>
                    - C++ Bible<br>
                    - How to Program C++<br>
                ";
            } else if ($books == 'vbb') {
                echo "
                    - Introduction to Visual Basic<br>
                    - How to Program Visual Basic<br>
                    - Visual Basic for Dummies<br>
                    - Visual Basic Bible<br>
                    - Visual Basic Direct<br>
                ";
            } else if ($books == 'fiction') {
                echo "
                    - Golden Compass<br>
                    - Twilight<br>
                    - Harry Potter: Order of Phoenix<br>
                    - Lord of the Rings: Return of the King<br>
                    - Dark Towers<br>
                ";
            } else if ($books == 'period') {
                echo "
                    - Inquirer<br>
                    - Manila Bulletin<br>
                    - Sun Star<br>
                    - Daily Star<br>
                    - Daily Visayan Star<br>
                ";
            }
        }
        ?>
    </form>
</body>

</html>