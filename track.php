<?php
include 'db.php';

function getDevice($ua) {
    if (preg_match('/mobile/i', $ua)) return 'mobile';
    if (preg_match('/tablet/i', $ua)) return 'tablet';
    return 'desktop';
}

function getBrowser($ua) {
    if (str_contains($ua, 'Chrome')) return 'Chrome';
    if (str_contains($ua, 'Firefox')) return 'Firefox';
    if (str_contains($ua, 'Safari')) return 'Safari';
    return 'Other';
}

$page     = $_GET['page'] ?? 'home';
$ip       = $_SERVER['REMOTE_ADDR'];
$ua       = $_SERVER['HTTP_USER_AGENT'];
$referrer = $_SERVER['HTTP_REFERER'] ?? 'Direct';
$device   = getDevice($ua);
$browser  = getBrowser($ua);

// Country fetch (free API)
$geo     = @file_get_contents("http://ip-api.com/json/$ip");
$geo     = json_decode($geo, true);
$country = $geo['country'] ?? 'Unknown';

$stmt = $conn->prepare("INSERT INTO visitors 
    (page, ip_address, country, device, browser, referrer) 
    VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $page, $ip, $country, $device, $browser, $referrer);
$stmt->execute();

// 1x1 transparent pixel return karta hai (no error on page)
header('Content-Type: image/gif');
echo base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7');
?>