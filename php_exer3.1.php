<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>PHP Exercise 3.1</h1>
    <form action="" method="post">
        <?php
        $gross_salary = 0;
        $tax = 0;
        $deduction = 0;
        $net_salary = 0;
        $empStatus = "";
        $civilStatus = "";
        if (isset($_POST['btnComputeSalary'])) {
            $days = $_POST['days'];
            $empStatus = $_POST['empStatus'] ?? '';
            $civilStatus = $_POST['civilStatus'] ?? '';

            if (!is_numeric($days)) {
                $gross_salary = "Please enter a valid number for No. of Days Worked.";
                $tax = "0";
                $deduction = "Please enter a valid number for No. of Days Worked.";
                $net_salary = "Please enter a valid number for No. of Days Worked.";
            } else {
                $raw_gross_salary = 0;
                $raw_deduction = 0;

                if ($empStatus == "regular") {
                    $raw_gross_salary = $days * 500;
                } else if ($empStatus == "probationary") {
                    $raw_gross_salary = $days * 400;
                } else if ($empStatus == "casual") {
                    $raw_gross_salary = $days * 300;
                }

                if ($civilStatus == "single") {
                    $tax = 12;
                } else if ($civilStatus == "widow") {
                    $tax = 7;
                } else if ($empStatus == "probationary") {
                    $tax = 10;
                } else {
                    $tax = 0;
                }

                if ($civilStatus == "single") {
                    $raw_deduction = $raw_gross_salary * ($tax / 100);
                } else if ($civilStatus == "widow") {
                    $raw_deduction = $raw_gross_salary * ($tax / 100);
                } else if ($empStatus == "probationary") {
                    $raw_deduction = $raw_gross_salary * ($tax / 100);
                }

                $raw_net_salary = $raw_gross_salary - $raw_deduction;

                $gross_salary = number_format($raw_gross_salary, 2);
                $deduction = number_format($raw_deduction, 2);
                $net_salary = number_format($raw_net_salary, 2);
            }
        }

        ?>
        <label for="days">No. of Days Worked:</label>
        <input type="text" name="days" required><br><br>

        <label for="empStatus">Employee Status:</label>
        <select name="empStatus" required>
            <option value="" disabled selected hidden>Emp. Status</option>
            <option value="regular">Regular</option>
            <option value="probationary">Probationary</option>
            <option value="casual">Casual</option>
        </select><br><br>

        <label for="civilStatus">Civil Status:</label>
        <select name="civilStatus" required>
            <option value="" disabled selected hidden>Civil Status</option>
            <option value="single">Single</option>
            <option value="married">Married</option>
            <option value="widow">Widow</option>
        </select><br><br>

        <input type="submit" value="Compute Salary" name="btnComputeSalary"><br><br>

        <label>Gross Salary: <?= $gross_salary ?></label><br>
        <label>Tax: <?= $tax . "%"; ?></label><br>
        <label>Deduction: <?= $deduction; ?></label><br>
        <label>Net Salary : <?= $net_salary; ?></label><br>

    </form>

</body>

</html>