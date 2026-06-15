<?php
require 'config.php';
require 'db.php';
$amount = $_POST['amount'] ?? 0;

$order_id = uniqid("ORD_");
$amount = 25.00; // In real app, fetch from cart/session

// Get Access Token
$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => PAYPAL_API_BASE . "/v1/oauth2/token",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_USERPWD => PAYPAL_CLIENT_ID . ":" . PAYPAL_SECRET,
    CURLOPT_POSTFIELDS => "grant_type=client_credentials",
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        "Accept: application/json",
        "Accept-Language: en_US"
    ]
]);

$result = json_decode(curl_exec($ch));
$accessToken = $result->access_token;
curl_close($ch);

// Create Payment
$paymentData = [
    'intent' => 'sale',
    'redirect_urls' => [
        'return_url' => 'http://localhost/execute-payment.php',
        'cancel_url' => 'http://localhost/cancel.php'
    ],
    'payer' => ['payment_method' => 'paypal'],
    'transactions' => [[
        'amount' => ['total' => number_format($amount, 2), 'currency' => 'USD'],
        'description' => 'Order #' . $order_id
    ]]
];

$ch = curl_init(PAYPAL_API_BASE . "/v1/payments/payment");
curl_setopt_array($ch, [
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "Authorization: Bearer $accessToken"
    ],
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POSTFIELDS => json_encode($paymentData)
]);

$payment = json_decode(curl_exec($ch), true);
curl_close($ch);
// Insert order first
$orderStmt = $con->prepare("INSERT INTO orders (order_id, amount, status) VALUES (?, ?, 'pending')");
$orderStmt->bind_param("sd", $order_id, $amount);

if (!$orderStmt->execute()) {
    die("Order insert failed: " . $orderStmt->error);
}

// Log payment initiation
$payment_method = "paypal";
$stmt = $con->prepare("INSERT INTO payments (order_id, payment_method, amount, status) VALUES (?, ?, ?, 'created')");
$stmt->bind_param("ssd", $order_id, $payment_method, $amount);

if (!$stmt->execute()) {
    die("Payment insert failed: " . $stmt->error);
}



// Redirect to approval
foreach ($payment['links'] as $link) {
    if ($link['rel'] === 'approval_url') {
        header("Location: " . $link['href']);
        exit;
    }
}

echo "Error creating payment.";
