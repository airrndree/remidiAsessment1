<?php 
include 'koneksi.php'; 
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
</head>

<body>

<div class="register-container">
    <div class="card-register   ">
        <h2>Register</h2>

        <form method="POST">
            <label>Nama</label><br>
            <input type="text" name="nama" required><br><br>

            <label>Email</label><br>
            <input type="email" name="email" required><br><br>

            <label>Password</label><br>
            <input type="password" name="password" required minlength="6"><br><br>
            
            <button class="btn" name="register">Daftar</button>
        </form>

        <br>
        <p>Sudah punya akun? <a href="login.php">Login</a></p>

        <?php
        if (isset($_POST['register'])) {
            $nama = $_POST['nama'];
            $email = $_POST['email'];
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

            $cek = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
            
            if (mysqli_num_rows($cek) > 0) {
                echo "<p style='color:red;'>Email sudah terdaftar!</p>";
            } else {

                mysqli_query($conn, "INSERT INTO users (nama, email, password)
                VALUES ('$nama', '$email', '$password')");

                echo "<p style='color:green;'>Registrasi berhasil! Silakan login.</p>";
            }
        }
        ?>

    </div>
</div>
<?php include 'footer.php'; ?>
</body>
</html>