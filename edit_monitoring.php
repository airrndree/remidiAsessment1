<?php 
include 'koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}

if (!isset($_GET['id'])) {
    header("Location: monitoring.php");
}

$id = $_GET['id'];

// ambil data
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM monitoring WHERE id='$id'"));

if (!$data) {
    echo "Data tidak ditemukan!";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Monitoring</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container">
<div class="card">

<h2>Edit Data Monitoring</h2>

<form method="POST" enctype="multipart/form-data">

    <label>Lokasi</label>
    <input type="text" name="lokasi" value="<?= $data['lokasi_sungai'] ?>" required><br><br>

    <label>Waktu</label>
    <input type="datetime-local" name="waktu"
        value="<?= date('Y-m-d\TH:i', strtotime($data['waktu_pengukuran'])) ?>" required><br><br>

    <label>Tinggi Air</label>
    <input type="number" name="tinggi" value="<?= $data['tinggi_air'] ?>" required><br><br>

    <label>Deskripsi</label>
    <textarea name="deskripsi"><?= $data['deskripsi'] ?></textarea><br><br>

    <label>Foto Lama</label><br>
    <img src="folder_uploads/<?= $data['foto_bukti'] ?>" width="100"><br><br>

    <label>Ganti Foto</label>
    <input type="file" name="foto"><br><br>

    <button class="btn" name="update">Update</button>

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

if (isset($_POST['update'])) {

    $lokasi = $_POST['lokasi'];
    $waktu = $_POST['waktu'];
    $tinggi = $_POST['tinggi'];
    $deskripsi = $_POST['deskripsi'];

    $status = getStatus($tinggi);

    // cek upload foto
    if (!empty($_FILES['foto']['name'])) {

        $namaFile = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];

        move_uploaded_file($tmp, "folder_uploads/" . $namaFile);

        mysqli_query($conn, "UPDATE monitoring SET
            lokasi_sungai='$lokasi',
            waktu_pengukuran='$waktu',
            tinggi_air='$tinggi',
            status_banjir='$status',
            deskripsi='$deskripsi',
            foto_bukti='$namaFile'
            WHERE id='$id'
        ");

    } else {

        mysqli_query($conn, "UPDATE monitoring SET
            lokasi_sungai='$lokasi',
            waktu_pengukuran='$waktu',
            tinggi_air='$tinggi',
            status_banjir='$status',
            deskripsi='$deskripsi'
            WHERE id='$id'
        ");
    }

    header("Location: monitoring.php");
}
?>