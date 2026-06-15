<?php
session_start();
if (!isset($_SESSION['admin_email'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
</head>
<body>
    <div class="container text-center">
        <h1>Admin Dashboard</h1>
        <p>Welcome, <?php echo $_SESSION['admin_email']; ?></p>

        <a href="insert-product.php" class="btn btn-success">Insert Product</a>
        <a href="view-orders.php" class="btn btn-info">View Orders</a>
        <a href="view-payments.php" class="btn btn-warning">View Payments</a>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
</body>
</html>
