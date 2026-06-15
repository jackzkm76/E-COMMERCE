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
    <title>View Orders</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
</head>
<body class="container">
    <h2>Orders</h2>
    <table class="table table-bordered">
        <thead>
            <tr><th>Order ID</th><th>Amount</th><th>Status</th></tr>
        </thead>
        <tbody>
            <?php
            $get_orders = "SELECT * FROM orders";
            $run_orders = mysqli_query($con, $get_orders);
            while ($row = mysqli_fetch_assoc($run_orders)) {
                echo "<tr>
                        <td>{$row['order_id']}</td>
                        <td>{$row['amount']}</td>
                        <td>{$row['status']}</td>
                    </tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>
