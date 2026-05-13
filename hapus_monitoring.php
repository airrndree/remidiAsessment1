<?php
include 'koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}

$id = $_GET['id'];

// ambil data dulu
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM monitoring WHERE id='$id'"));

// hapus file
if ($data && file_exists("folder_uploads/" . $data['foto_bukti'])) {
    unlink("folder_uploads/" . $data['foto_bukti']);
}

// hapus database
mysqli_query($conn, "DELETE FROM monitoring WHERE id='$id'");

header("Location: monitoring.php");
?>