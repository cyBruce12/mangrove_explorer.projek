<?php
// 1. Registrasi User Baru
$regData = json_encode([
    "name" => "Test Checkin " . rand(1, 999),
    "origin_city" => "Bogor",
    "organization" => "Pribadi",
    "visit_purpose_id" => 1
]);

$ch = curl_init("http://127.0.0.1:8000/api/v1/auth/register");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json", "Accept: application/json"]);
curl_setopt($ch, CURLOPT_POSTFIELDS, $regData);
$regRes = json_decode(curl_exec($ch), true);
curl_close($ch);

$token = $regRes['data']['token'] ?? null;
if (!$token) {
    die("Registrasi Gagal: " . json_encode($regRes));
}

echo "1. Registrasi Berhasil. Token: " . substr($token, 0, 20) . "...\n";

// 2. Set Consent
$consentData = json_encode([
    "type" => "location",
    "version" => "1.0",
    "granted" => true
]);

$ch = curl_init("http://127.0.0.1:8000/api/v1/me/consents");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Authorization: Bearer $token", "Content-Type: application/json", "Accept: application/json"]);
curl_setopt($ch, CURLOPT_POSTFIELDS, $consentData);
$consentRes = json_decode(curl_exec($ch), true);
curl_close($ch);

echo "2. Consent: " . (isset($consentRes['success']) ? "Berhasil" : json_encode($consentRes)) . "\n";

// 3. Check-in
$checkInData = json_encode([
    "qr_token" => "GT-01",
    "party_size" => 1
]);

$ch = curl_init("http://127.0.0.1:8000/api/v1/visits/check-in");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Authorization: Bearer $token", "Content-Type: application/json", "Accept: application/json"]);
curl_setopt($ch, CURLOPT_POSTFIELDS, $checkInData);
$checkInRes = json_decode(curl_exec($ch), true);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "3. Check-in (HTTP $httpCode):\n";
echo json_encode($checkInRes, JSON_PRETTY_PRINT) . "\n";
