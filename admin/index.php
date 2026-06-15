<?php
include('includes/auth.php');
include('includes/db.php');
?>

<h2>Admin Dashboard</h2>

<div>
    <p>Total Products: <?php echo mysqli_num_rows(mysqli_query($con, "SELECT * FROM products")); ?></p>
    <p>Total Orders: <?php echo mysqli_num_rows(mysqli_query($con, "SELECT * FROM orders")); ?></p>
    <p>Total Payments: <?php echo mysqli_num_rows(mysqli_query($con, "SELECT * FROM mpesa_payments")); ?></p>
</div>
<a href="logout.php">Logout</a>
