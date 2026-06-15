<?php
session_start();
$active = "Checkout";
include('db.php');
include("functions.php");
include("header.php");
?>

<!-- Breadcrumb Section Begin -->
<div class="breacrumb-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-text product-more">
                    <a href="index.php"><i class="fa fa-home"></i> Home</a>
                    <a href="shop.php">Shop</a>
                    <span>Check Out</span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb Section End -->

<!-- Checkout Section Begin -->
<section class="checkout-section spad">
    <div class="container">
        <form class="checkout-form">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="checkout-content mb-4">
                        <a href="shop.php" class="content-btn">Continue Shopping</a>
                    </div>
                    <div class="place-order">
                        <h4>Your Order</h4>
                        <div class="order-total mb-4">
                            <ul class="order-table">
                                <li>Products <span>Total</span></li>
                                <?php checkoutProds(); ?>
                                <li class="fw-normal">Subtotal <span><?php total_price(); ?></span></li>
                                <li class="total-price">Total <span><?php total_price(); ?></span></li>
                            </ul>
                        </div>
                        <div class="order-btn">
                            <h5 class="mb-3">Select Payment Method</h5>
                            <a href="payment-mpesa.php" class="proceed-btn d-block mb-3" style="background-color: #28a745;">Pay with M-PESA</a>
                            <a href="create-payment.php" class="proceed-btn d-block" style="background-color: #f0ad4e;">Pay with Visa Card (PayPal)</a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
<!-- Checkout Section End -->

<?php include('footer.php'); ?>

<?php
// Place order on GET trigger, optional for later use
if (isset($_GET['place'])) {
    $c_id = $_SESSION['customer_email'];

    $query = "SELECT * FROM customer WHERE customer_email= '$c_id'";
    $run_query = mysqli_query($con, $query);
    $get_query = mysqli_fetch_array($run_query);
    $custom_id = $get_query['customer_id'];

    $get_items = "SELECT * FROM cart WHERE c_id = '$c_id'";
    $run_items = mysqli_query($con, $get_items);

    $total_q = 0;
    $final_price = 0;

    while ($row_items = mysqli_fetch_array($run_items)) {
        $p_id = $row_items['products_id'];
        $pro_qty = $row_items['qty'];

        $get_item = "SELECT * FROM products WHERE products_id = '$p_id'";
        $run_item = mysqli_query($con, $get_item);

        while ($row_item = mysqli_fetch_array($run_item)) {
            $pro_price = $row_item['product_price'];
            $total_q += $pro_qty;
            $pro_total_p = $pro_price * $pro_qty;
            $final_price += $pro_total_p;
        }
    }

    $order = "INSERT INTO orders (order_qty, order_price, c_id, date) VALUES ('$total_q','$final_price','$custom_id',NOW())";
    $run_order = mysqli_query($con, $order);

    $cart_clear = "DELETE FROM cart WHERE c_id = '$c_id'";
    $run_clear = mysqli_query($con, $cart_clear);

    echo "<script>alert('Order Placed. Thank you for shopping!');</script>";
    echo "<script>window.open('account.php?orders','_self');</script>";
}
?>
