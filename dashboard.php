<?php include 'koneksi.php'; 
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="assets/style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container">
    <h2 class="judul-monitoring">Halo, <?= $_SESSION['user']['nama']; ?></h2>

<?php
$total = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM monitoring"));
$aman = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM monitoring WHERE status_banjir='Aman'"));
$waspada = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM monitoring WHERE status_banjir='Waspada'"));
$bahaya = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM monitoring WHERE status_banjir='Bahaya'"));
?>

<div class="card">Total Data: <?= $total ?></div>
<div class="card">Aman: <?= $aman ?></div>
<div class="card">Waspada: <?= $waspada ?></div>
<div class="card">Bahaya: <?= $bahaya ?></div>

</div>
<?php include 'footer.php'; ?>
</body>
</html>