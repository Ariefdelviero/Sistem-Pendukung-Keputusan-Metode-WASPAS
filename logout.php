<?php
session_start();

// Hapus semua session
session_unset();
session_destroy();

// Hapus cache agar tidak bisa back ke halaman sebelumnya
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1
header("Pragma: no-cache"); // HTTP 1.0
header("Expires: 0"); // Proxies

// Redirect ke halaman login
header("Location: index.php"); // atau ganti ke login.php jika itu halaman login
exit();
?>
