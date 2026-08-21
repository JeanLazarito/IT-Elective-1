<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>PHP Exercise 2.6</h1>
    <form action="" method="post">
        <?php
        $raw_gross_salary = 0;
        $raw_deduction = 0;
        $raw_net_salary = 0;
        if (isset($_POST['btnComputeSalary'])) {
            $days = $_POST['days'];
            $rate = $_POST['rate'];
            if (!is_numeric($days) || !is_numeric($rate)) {
                $gross_salary = "Please enter a valid number.";
                $deduction = "Please enter a valid number.";
                $net_salary = "Please enter a valid number.";
            } else {
                $raw_gross_salary = $days * $rate;
                $raw_deduction =  $raw_gross_salary * 0.10;
                $raw_net_salary = $raw_gross_salary - $raw_deduction;

                $gross_salary = number_format($raw_gross_salary, 2);
                $deduction = number_format($raw_deduction, 2);
                $net_salary = number_format($raw_net_salary, 2);
            }
        } else {
            $gross_salary = number_format($raw_gross_salary, 2);
            $deduction = number_format($raw_deduction, 2);
            $net_salary = number_format($raw_net_salary, 2);
        }
        ?>
        <label for="days">Number of Days Work:</label>
        <input type="text" name="days" placeholder="0" required><br><br>

        <label for="rate">Rate Per Day:</label>
        <input type="text" name="rate" placeholder="0" required><br><br>

        <input type="submit" name="btnComputeSalary" value="Compute Salary"><br><br>

        <label>Gross Salary: <?php echo $gross_salary; ?></label><br>
        <label>Deduction: <?php echo $deduction; ?></label><br>
        <label>Net Salary: <?php echo $net_salary; ?></label>
    </form>
</body>

</html>