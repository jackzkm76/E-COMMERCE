<?php
include("db.php");
session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            padding: 40px;
        }
        .order-confirmation-box {
            max-width: 600px;
            margin: auto;
            padding: 25px;
            border: 1px solid #ddd;
            background: #f8fff8;
            border-left: 5px solid #28a745;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .order-confirmation-box h3 {
            color: #28a745;
        }
        .order-confirmation-box p {
            font-size: 16px;
            margin: 8px 0;
        }
        .print-btn {
            margin-top: 20px;
            background-color: #007bff;
            border: none;
            color: white;
            padding: 10px 18px;
            font-size: 16px;
            border-radius: 4px;
            cursor: pointer;
        }
        .print-btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<?php
if (isset($_SESSION['order_id'])) {
    $order_id = $_SESSION['order_id'];
    $customer_email = $_SESSION['customer_email'] ?? '';

    $query = "SELECT * FROM orders WHERE order_id = '$order_id'";
    $run_query = mysqli_query($con, $query);

    if ($order = mysqli_fetch_assoc($run_query)) {
        $qty = $order['order_qty'];
        $total = $order['order_price'];
        $date = $order['date'];

        echo "
        <div class='order-confirmation-box'>
            <h3>Thank you for your order!</h3>
            <p><strong>Order ID:</strong> {$order['order_id']}</p>
            <p><strong>Quantity:</strong> $qty</p>
            <p><strong>Total Price:</strong> KES $total</p>
            <p><strong>Order Date:</strong> $date</p>

            <button onclick='window.print()' class='print-btn'>🖨 Print Invoice</button>
        </div>
        ";

        // ✅ Send confirmation email
        if (!empty($customer_email)) {
            $to = $customer_email;
            $subject = "Order Confirmation - Order #$order_id";
            $message = "Thank you for your order!\n\nOrder ID: $order_id\nQuantity: $qty\nTotal: KES $total\nDate: $date\n\nWe will contact you once your order is shipped.";
            $headers = "From: no-reply@yourstore.com";

            @mail($to, $subject, $message, $headers); // Use @ to suppress errors in dev
        }

    } else {
        echo "<p style='color:red; text-align:center;'>Order not found.</p>";
    }
} else {
    echo "<p style='color:red; text-align:center;'>No recent order to display.</p>";
}
?>

</body>
</html>
