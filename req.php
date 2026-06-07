<?php
$id = $_GET['id'];
$title = $_GET['title'];
$price = $_GET['price'];
$curl = curl_init();
    curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://dev.khalti.com/api/v2/epayment/initiate/',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
CURLOPT_POSTFIELDS => json_encode([
    "return_url" => "http://localhost/php/ecommerce/khalti-php-main/verify.php",

    "website_url" => "http://localhost/php/ecommerce/khalti-php-main/verify.php",

    "amount" => $price * 100,

    "purchase_order_id" => "Order01",

    "purchase_order_name" => "test",

    "customer_info" => [
        "name" => "Test Bahadur",
        "email" => "test@khalti.com",
        "phone" => "9800000001"
    ]
]),
    CURLOPT_HTTPHEADER => array(
        'Authorization: key f473bfe1b82b4e79bd715a5bd50a13fc',
        'Content-Type: application/json',
    ),
    ));

$response = curl_exec($curl);
curl_close($curl);

$result = json_decode($response, true);
//print_r($result);

// Redirect user to Khalti
if (isset($result['payment_url'])) {
    header("Location: " . $result['payment_url']);
    exit;
} else {
    echo "Payment initiation failed";
}
