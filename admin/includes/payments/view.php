<?php include('../includes/auth.php'); include('../includes/db.php'); ?>

<h2>Payments</h2>

<table>
    <thead><tr><th>Method</th><th>Amount</th><th>Status</th></tr></thead>
    <tbody>
        <?php
        $mpesa = mysqli_query($con, "SELECT * FROM mpesa_payments");
        while ($row = mysqli_fetch_assoc($mpesa)) {
            echo "<tr><td>M-PESA</td><td>{$row['amount']}</td><td>{$row['status']}</td></tr>";
        }

        $stripe = mysqli_query($con, "SELECT * FROM stripe_payments");
        while ($row = mysqli_fetch_assoc($stripe)) {
            echo "<tr><td>Stripe</td><td>{$row['amount']}</td><td>Completed</td></tr>";
        }
        ?>
    </tbody>
</table>
