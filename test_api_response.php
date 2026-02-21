<?php
// Test API directly
$data = [
    'referrerName' => 'Test User',
    'referrerPhone' => '9876543210',
    'refereeName' => 'Test Friend',
    'refereePhone' => '9876543211',
    'projectType' => 'Residential Design',
    'consent' => true
];

$ch = curl_init('http://localhost/refer_page_2/api/submit_referral.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: $httpCode\n";
echo "Response: $response\n";
echo "\nIs valid JSON? " . (json_decode($response) !== null ? 'YES' : 'NO') . "\n";

if (json_decode($response) === null && $response !== '') {
    echo "JSON Error: " . json_last_error_msg() . "\n";
}
