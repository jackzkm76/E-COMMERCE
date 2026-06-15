<?php
include("db.php");
session_start();

if (isset($_SESSION['customer_email'])) {

    $c_email = $_SESSION['customer_email'];

    // Get customer ID
    $query = "SELECT * FROM customer WHERE customer_email = '$c_email'";
    $run_query = mysqli_query($con, $query);
    $get_query = mysqli_fetch_array($run_query);
    $custom_id = $get_query['customer_id'];

    // OPTIONAL: Insert a new order if required (uncomment if part of a checkout process)
    /*
    $total_q = 2; // replace with actual cart quantity
    $final_price = 1500; // replace with actual total price

    $order = "INSERT INTO orders (order_qty, order_price, c_id, date) VALUES ('$total_q','$final_price','$custom_id',NOW())";
    $run_order = mysqli_query($con, $order);

    if ($run_order) {
        $last_order_id = mysqli_insert_id($con);
        $_SESSION['order_id'] = $last_order_id;
    }
    */

    // Fetch all orders for the customer
    $get_orders = "SELECT * FROM orders WHERE c_id = '$custom_id' ORDER BY date DESC";
    $run_orders = mysqli_query($con, $get_orders);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Orders</title>
    <style>
        .cart-table {
            max-width: 800px;
            margin: 30px auto;
            background: #fff;
            padding: 20px;
            border: 1px solid #ddd;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-family: Arial, sans-serif;
        }
        thead {
            background-color: #f5f5f5;
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
        }
        tr:not(:last-child) {
            border-bottom: 1px solid #ebebeb;
        }
        th {
            font-size: 16px;
            font-weight: bold;
        }
        .first-row {
            font-size: 15px;
        }
    </style>
</head>
<body>

<div class="cart-table">
    <h2>Your Orders</h2>
    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Price (KES)</th>
                <th>Quantity</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while ($row = mysqli_fetch_array($run_orders)) {
                $o_id = $row['order_id'];
                $o_qty = $row['order_qty'];
                $o_price = $row['order_price'];
                $o_date = $row['date'];

                echo "
                <tr>
                    <td class='first-row'>$o_id</td>
                    <td class='first-row'>$o_price</td>
                    <td class='first-row'>$o_qty</td>
                    <td class='first-row'>$o_date</td>
                </tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>
<?php
} else {
    echo "<p style='text-align:center; color:red;'>You must be logged in to view your orders.</p>";
}
?>
