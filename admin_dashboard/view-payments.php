<?php
session_start();
if (!isset($_SESSION['admin_email'])) {
    header("Location: login.php");
    exit();
}
include('db.php');
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Payments</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
</head>
<body class="container">
    <h2>Payments</h2>
    <table class="table table-bordered">
        <thead>
            <tr><th>Payment ID</th><th>Order ID</th><th>Amount</th></tr>
        </thead>
        <tbody>
            <?php
            $get_payments = "SELECT * FROM payments";
            $run_payments = mysqli_query($con, $get_payments);
            while ($row = mysqli_fetch_assoc($run_payments)) {
                echo "<tr>
                        <td>{$row['payment_id']}</td>
                        <td>{$row['order_id']}</td>
                        <td>{$row['amount']}</td>
                    </tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>
