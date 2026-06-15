<?php
$active = "Register";

include("db.php");
include("functions.php");
include('header.php');
?>

<!-- Breadcrumb Section Begin -->
<div class="breacrumb-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-text">
                    <a href="index.php"><i class="fa fa-home"></i> Home</a>
                    <span>Register</span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb Section End -->

<!-- Register Section Begin -->
<div class="register-login-section spad">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-6 offset-lg-3">
                <div class="register-form">
                    <h2>Register</h2>
                    <form action="register.php" method="post" id="registerForm">
                        <div class="group-input">
                            <label for="username">Name *</label>
                            <input type="text" id="username" name="name" required>
                            <div id="nameerr" style="margin:10px 0;"></div>
                        </div>
                        <div class="group-input">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" required>
                            <div id="emailerr" style="margin:10px 0;"></div>
                        </div>
                        <div class="group-input">
                            <label for="password">Password *</label>
                            <input type="password" id="password" name="password" required>
                        </div>
                        <button type="submit" class="site-btn register-btn" name="register">REGISTER</button>
                    </form>
                    <div class="switch-login">
                        <a href="login.php" class="or-login">Or Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Register Section End -->

<?php include('footer.php'); ?>

<script>
    $("#registerForm").submit(function(event) {
        var name = $('#username').val().trim();
        var email = $('#email').val().trim();
        var letters = /^[A-Za-z\s]+$/;
        var emailRegex = /^\S+@\S+\.\S+$/;

        $("#nameerr").html('');
        $("#emailerr").html('');

        if (!name.match(letters)) {
            $("#nameerr").html("<span class='alert alert-danger'>Enter a valid name (letters and spaces only)</span>");
            event.preventDefault();
        }

        if (!email.match(emailRegex)) {
            $("#emailerr").html("<span class='alert alert-danger'>Enter a valid email address</span>");
            event.preventDefault();
        }
    });
</script>

</body>
</html>

<?php
if (isset($_POST['register'])) {
    $c_name = mysqli_real_escape_string($con, $_POST['name']);
    $c_email = mysqli_real_escape_string($con, $_POST['email']);
    $c_pass = password_hash($_POST['password'], PASSWORD_DEFAULT); // Secure password hashing
    $c_ip = getRealIpUser();

    // Insert customer into database
    $insert_customer = "INSERT INTO customer (customer_name, customer_email, customer_pass, customer_ip)
                        VALUES ('$c_name', '$c_email', '$c_pass', '$c_ip')";

    $run_customer = mysqli_query($con, $insert_customer);

    if ($run_customer) {
        $_SESSION['customer_email'] = $c_email;

        echo "<script>alert('Account registered successfully. You are now logged in.')</script>";
        echo "<script>window.open('index.php','_self')</script>";
    } else {
        echo "<script>alert('Registration failed. Please try again.')</script>";
    }
}
?>
