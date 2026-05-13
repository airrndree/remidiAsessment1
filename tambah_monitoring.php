<?php 
include 'koneksi.php'; 
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container">
<div class="card">

<h2>Tambah Data Monitoring</h2>

<form method="POST" enctype="multipart/form-data">

    <label>Lokasi Sungai</label><br>
    <input type="text" name="lokasi" required><br><br>

    <label>Waktu Pengukuran</label><br>
    <input type="datetime-local" name="waktu" required><br><br>

    <label>Tinggi Air (cm)</label><br>
    <input type="number" name="tinggi" required><br><br>

    <label>Deskripsi</label><br>
    <textarea name="deskripsi"></textarea><br><br>

    <label>Foto</label><br>
    <input type="file" name="foto" required><br><br>

    <button class="btn" name="simpan">Simpan Data</button>

</form>

</div>
</div>
<?php include 'footer.php'; ?>
</body>
</html>

<?php
function getStatus($tinggi) {
    if ($tinggi <= 50) return "Aman";
    elseif ($tinggi <= 100) return "Waspada";
    else return "Bahaya";
}

if (isset($_POST['simpan'])) {

    $lokasi = $_POST['lokasi'];
    $waktu = $_POST['waktu'];
    $tinggi = $_POST['tinggi'];
    $deskripsi = $_POST['deskripsi'];

    $status = getStatus($tinggi);

    $namaFile = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    move_uploaded_file($tmp, "folder_uploads/" . $namaFile);

    mysqli_query($conn, "INSERT INTO monitoring 
    VALUES ('', '{$_SESSION['user']['id']}', '$lokasi', '$waktu', '$tinggi', '$status', '$deskripsi', '$namaFile')");

    header("Location: monitoring.php");
}
?>