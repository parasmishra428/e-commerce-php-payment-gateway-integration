<?php

$khalti_secret_key = "f473bfe1b82b4e79bd715a5bd50a13fc";

$pidx = $_GET['pidx'] ?? '';

if (!$pidx) {
    die("No pidx found");
}

$data = [
    "pidx" => $pidx
];

$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => "https://dev.khalti.com/api/v2/epayment/lookup/",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($data),
    CURLOPT_HTTPHEADER => [
        "Authorization: Key $khalti_secret_key",
        "Content-Type: application/json"
    ],
]);

$response = curl_exec($curl);
curl_close($curl);

$result = json_decode($response, true);

echo "<pre>";
print_r($result);
echo "</pre>";

// Check status
if ($result['status'] === 'Completed') {
    echo " Payment Successful!";
    // Save order to database here
} else {
    echo " Payment Failed or Pending";
}
