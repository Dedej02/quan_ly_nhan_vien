<?php
session_start();
$_SESSION = array();
session_destroy();

// Set cookies with an expiration time in the past to delete them
$cookieExpiration = time() + (7 * 24 * 60 * 60); // 7 ngày sau

// Delete cookies
setcookie('loggin', '', $cookieExpiration, '/', '', false, true);
setcookie('hoTen', '', $cookieExpiration, '/', '', false, true);
setcookie('idNguoiDung', '', $cookieExpiration, '/', '', false, true);
setcookie('vaiTro', '', $cookieExpiration, '/', '', false, true);

// Optionally, clear the cookies in the current script
$_COOKIE['loggin'] = '';
$_COOKIE['hoTen'] = '';
$_COOKIE['idNguoiDung'] = '';
$_COOKIE['vaiTro'] = '';

header("Location: login");
exit;
?>