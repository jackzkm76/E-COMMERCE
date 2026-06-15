<?php
session_start();
include('db.php');

if (isset($_POST['login'])) {
    $admin_email = $_POST['email'];
    $admin_pass = $_POST['password'];

    $get_admin = "SELECT * FROM admins WHERE admin_email='$admin_email' AND admin_pass='$admin_pass'";
    $run_admin = mysqli_query($con, $get_admin);

    if (mysqli_num_rows($run_admin) == 1) {
        $_SESSION['admin_email'] = $admin_email;
        header("Location: dashboard.php");
    } else {
        echo "<script>alert('Invalid login')</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
</head>
<body class="container">
    <h2 class="text-center">Admin Login</h2>
    <form method="post" class="form-horizontal" style="margin-top: 30px;">
        <div class="form-group">
            <label class="col-sm-2 control-label">Email:</label>
            <div class="col-sm-6">
                <input type="email" name="email" class="form-control" required>
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-2 control-label">Password:</label>
            <div class="col-sm-6">
                <input type="password" name="password" class="form-control" required>
            </div>
        </div>
        <div class="form-group text-center">
            <input type="submit" name="login" class="btn btn-primary" value="Login">
        </div>
    </form>
</body>
</html>
