<?php
require 'config.php';
require 'db.php';

$paymentId = $_GET['paymentId'] ?? '';
$payerId = $_GET['PayerID'] ?? '';

if (!$paymentId || !$payerId) {
    die("Invalid request.");
}

// Get access token
$ch = curl_init(PAYPAL_API_BASE . "/v1/oauth2/token");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_USERPWD => PAYPAL_CLIENT_ID . ":" . PAYPAL_SECRET,
    CURLOPT_POSTFIELDS => "grant_type=client_credentials",
    CURLOPT_POST => true
]);
$response = json_decode(curl_exec($ch));
$accessToken = $response->access_token;
curl_close($ch);

// Execute payment
$ch = curl_init(PAYPAL_API_BASE . "/v1/payments/payment/$paymentId/execute");
curl_setopt_array($ch, [
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "Authorization: Bearer $accessToken"
    ],
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POSTFIELDS => json_encode(['payer_id' => $payerId])
]);
$response = json_decode(curl_exec($ch), true);
curl_close($ch);

// Extract order ID
$order_id = '';
if (!empty($response['transactions'][0]['description'])) {
    preg_match('/Order #(\w+)/', $response['transactions'][0]['description'], $matches);
    $order_id = $matches[1] ?? '';
}

// Update DB
if ($order_id && $response['state'] === 'approved') {
    $stmt = $con->prepare("UPDATE payments SET status='approved', paypal_payment_id=? WHERE order_id=?");
    $stmt->bind_param("ss", $paymentId, $order_id);
    $stmt->execute();

    echo "<h2>Payment successful for Order #$order_id!</h2>";
} else {
    echo "<h2>Payment failed.</h2>";
}
