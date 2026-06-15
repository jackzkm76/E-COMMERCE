
<?php
session_start();
$active = "Login";
include("db.php");
include("functions.php");
include("header.php");
?>

<!-- Breadcrumb Section Begin -->
<div class="breacrumb-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-text">
                    <a href="index.php"><i class="fa fa-home"></i> Home</a>
                    <span>Login</span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb Form Section Begin -->

<!-- Register Section Begin -->
<div class="register-login-section spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 offset-lg-3">
                <div class="login-form">
                    <h2>Login</h2>
                    <form action="login.php" method="post">
                        <div class="group-input">
                            <label for="username">Email *</label>
                            <input type="text" id="username" name="cemail" required>
                            <div id="email_error"></div>
                        </div>
                        <div class="group-input">
                            <label for="pass">Password *</label>
                            <input type="password" id="pass" name="password" required>
                            <div id="password_error"></div>
                        </div>

                        <button name="login" class="site-btn login-btn">Sign In</button>
                    </form>
                    <div class="switch-login">
                        <a href="register.php" class="or-login">Or Create An Account</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Register Form Section End -->

<?php
include('footer.php');
?>

</body>
</html>

<?php
if (isset($_POST['login'])) {
    $log_email = $_POST['cemail'];
    $log_pass = $_POST['password'];

    // Use prepared statements to prevent SQL injection
    $stmt = $con->prepare("SELECT * FROM customer WHERE customer_email = ?");
    $stmt->bind_param("s", $log_email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        echo "
        <script>
            bootbox.alert({
                message: 'Invalid Username or Password',
                backdrop: true
            });
        </script>";
        exit();
    }

    $customer = $result->fetch_assoc();
    
    // Verify the password
    if (password_verify($log_pass, $customer['customer_pass'])) {
        $_SESSION['customer_email'] = $log_email;

        // Check if the user has items in the cart
        $c_id = $customer['customer_id']; // Assuming you have a customer_id field
        $select_cart = "SELECT * FROM cart WHERE c_id = ?";
        $stmt_cart = $con->prepare($select_cart);
        $stmt_cart->bind_param("i", $c_id);
        $stmt_cart->execute();
        $cart_result = $stmt_cart->get_result();

        if ($cart_result->num_rows == 0) {
            echo "<script>window.open('index.php?stat=1','_self')</script>";
        } else {
            echo "<script>window.open('check-out.php','_self')</script>";
        }
    } else {
        echo "
        <script>
            bootbox.alert({
                message: 'Invalid Username or Password',
                backdrop: true
            });
        </script>";
    }
}
?>