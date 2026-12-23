<?php
// Login via ClashScout account (counterpart: /hdd1/clashapp/accounts/warframe-login.php)
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_GET['token'])) {
    $_SESSION['ssoState'] = bin2hex(random_bytes(16));
    header('Location: https://clashscout.com/warframe-login?state=' . $_SESSION['ssoState']);
    exit;
}

$key = getenv('WARFRAME_SSO_KEY');
$state = $_SESSION['ssoState'] ?? '';
unset($_SESSION['ssoState']); // Every token works only once and only in the session that asked for it
[$payload, $signature] = explode('.', is_string($_GET['token']) ? $_GET['token'] : '', 2) + ['', ''];
$valid = $key && $state && hash_equals(hash_hmac('sha256', $payload, $key), $signature);
$user = $valid ? json_decode(hex2bin($payload), true) : null;
if (!$user || !hash_equals($state, $user['state']) || $user['exp'] < time()) {
    http_response_code(400);
    die('Login failed or expired. <a href="/login">Try again</a>');
}
session_regenerate_id(true);
$_SESSION['user'] = ['id' => $user['id'], 'username' => $user['username']];
header('Location: /');
