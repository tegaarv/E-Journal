<?php
// logout.php
session_start();

// Hancurkan semua data sesi
$_SESSION = array(); 
session_destroy();

// Arahkan kembali ke halaman utama
header("Location: index.php");
exit();
?>