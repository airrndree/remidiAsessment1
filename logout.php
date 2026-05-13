<?php
include 'koneksi.php';

// Hapus semua data session
session_unset();

// Hancurkan session
session_destroy();

// Redirect ke login
header("Location: login.php");
exit();
?>