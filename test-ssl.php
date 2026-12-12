
<?php

$url = 'https://api.sandbox.midtrans.com';

$ch = curl_init($url);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 20);

$response = curl_exec($ch);

$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$sslError = curl_error($ch);

echo "HTTP Status: " . $httpCode . PHP_EOL;
echo "SSL Error: " . ($sslError ?: 'None') . PHP_EOL;

curl_close($ch);
