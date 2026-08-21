<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>PHP Exercise 2.5</h1>
    <form action="" method="post">
        <?php
        $raw_amount = 0;
        $raw_interest = 0;
        $raw_payable = 0;
        $raw_monthly = 0;
        if (isset($_POST['btnCompute'])) {
            $amount = $_POST['amount'];
            $rate = $_POST['rate'];
            $period = $_POST['period'];
            if (!is_numeric($amount) || !is_numeric($rate) || !is_numeric($period)) {
                $loan_amount = "Please enter a valid number.";
                $total_interest = "Please enter a valid number.";
                $total_payable = "Please enter a valid number.";
                $monthly_payable = "Please enter a valid number.";
            } else {
                $raw_interest = ($amount * $rate * $period) / 100;
                $raw_payable = $amount + $raw_interest;
                $raw_monthly = $raw_payable / $period;

                $loan_amount = number_format($amount);
                $total_interest = number_format($raw_interest, 2);
                $total_payable = number_format($raw_payable, 2);
                $monthly_payable = number_format($raw_monthly, 2);
            }
        } else {
            $loan_amount = number_format($raw_amount, 2);
            $total_interest = number_format($raw_interest, 2);
            $total_payable = number_format($raw_payable, 2);
            $monthly_payable = number_format($raw_monthly, 2);
        }
        ?>
        <label for="amount">Amount Needed:</label>
        <input type="text" name="amount" required><br><br>

        <label for="rate">Interest Rate:</label>
        <input type="text" name="rate" required><br><br>

        <label for="payment">Payment Period:</label>
        <input type="text" name="period"><br><br>

        <input type="submit" name="btnCompute" value="Compute"><br><br>

        <label>Loan Amount: <?php echo $loan_amount; ?> </label><br>
        <label>Total Interest: <?php echo $total_interest; ?></label><br>
        <label>Total Payable: <?php echo $total_payable; ?></label><br>
        <label>Monthly Payable: <?php echo $monthly_payable; ?></label><br>
    </form>
</body>

</html>