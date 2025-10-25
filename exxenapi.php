<?php

$email = $_GET['email'] ?? '';
$password = $_GET['password'] ?? '';

if (empty($email) || empty($password)) {
    die(json_encode(["error" => "Email ve şifre gerekli."]));
}

$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, "https://api-crm.exxen.com/membership/login/email?key=90d806464edeaa965b75a40a5c090764");
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Host: api-crm.exxen.com",
    "Origin: com.exxen.ios",
    "Content-Type: application/x-www-form-urlencoded; charset=utf-8",
    "Accept: */*",
    "User-Agent: Exxen/1.0.23 (com.exxen.ios; build:5; iOS 15.5.0) Alamofire/5.4.4",
    "Accept-Language: tr-TR;q=1.0",
    "Cache-Control: no-cache",
]);

$data = http_build_query([
    'Email' => $email,
    'Password' => $password,
    'RememberMe' => 'true',
]);

curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

$response = curl_exec($ch);
$error = curl_error($ch);

curl_close($ch);

if ($error) {
    die(json_encode(["error" => "Bağlantı hatası: $error"]));
}

if (strpos($response, '"Success":true') !== false) {
    echo "Yes";
} else {
    echo "No";
}

?>
