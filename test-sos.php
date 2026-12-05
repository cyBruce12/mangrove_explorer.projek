<?php
$token = "11|A4dYBqtMNK18EEiDWgL5CKSGEJSQozYbYuKbXFp159496a2f";
$visitUuid = "22f04594-bcbf-4e9f-b94c-3776c3011b37";

$ch = curl_init("http://127.0.0.1:8000/api/v1/sos");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $token",
    "Accept: application/json",
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    "client_uuid" => "11111111-2222-3333-4444-555555555555",
    "visit_uid" => $visitUuid,
    "location" => ["lat" => -6.6001, "lng" => 106.8001, "accuracy_m" => 10],
    "category" => "lost",
    "message" => "Test SOS via PHP script."
]));

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: $httpCode\n";
echo "Response: $response\n";