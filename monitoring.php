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

<h2 class="judul-monitoring">Data Monitoring</h2>

<a href="tambah_monitoring.php" class="btn">+ Tambah Data</a>

<div class="card">
<table>
<tr>
    <th>Lokasi</th>
    <th>Waktu</th>
    <th>Tinggi</th>
    <th>Status</th>
    <th>Foto</th>
    <th>Aksi</th>
</tr>

<?php
$data = mysqli_query($conn, "SELECT * FROM monitoring WHERE user_id='{$_SESSION['user']['id']}'");

while ($d = mysqli_fetch_assoc($data)) {
?>
<tr>
    <td><?= $d['lokasi_sungai'] ?></td>
    <td><?= $d['waktu_pengukuran'] ?></td>
    <td><?= $d['tinggi_air'] ?> cm</td>
    <td><?= $d['status_banjir'] ?></td>
    <td>
        <img src="folder_uploads/<?= $d['foto_bukti'] ?>" width="70" style="border-radius:5px;">
    </td>
    <td class="aksi">
        <a href="hapus_monitoring.php?id=<?= $d['id'] ?>" 
           class="btn" 
           onclick="return confirm('Yakin ingin hapus data?')">
           Hapus
        <a href="edit_monitoring.php?id=<?= $d['id'] ?>" class="btn">Edit</a>
        </a>
    </td>
</tr>
<?php } ?>

</table>
</div>

</div>
<?php include 'footer.php'; ?>
</body>
</html>