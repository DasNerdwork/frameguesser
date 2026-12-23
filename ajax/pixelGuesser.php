<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '/hdd1/clashapp/db/clash-db.php';
include_once('/hdd1/clashapp/src/functions.php');

// Points go to the custom name from the settings, there are no accounts on the Warframe site
// ponytail: names are not protected, anyone can play under any name
$name = trim($_COOKIE['playername'] ?? '');
$points = filter_input(INPUT_POST, 'points', FILTER_VALIDATE_INT, ['options' => ['min_range' => 100, 'max_range' => 200]]);
$sameSite = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest'; // CSRF protection, cross-site requests cannot set this header
$tooFast = time() - ($_SESSION['lastScore'] ?? 0) < 3; // New rounds start every 4s at most

if (!isValidPlayerName($name) || !$points || !$sameSite || $tooFast) {
    die('error');
}
$_SESSION['lastScore'] = time();
echo (new DB())->addWarframePoints($name, $points) ? 'success' : 'error';
