<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="assets/style.css">
</head>

<body>

<div class="login-container">
<div class="card-login">
<h2>Login</h2>

<form method="POST">
    Email: <input type="email" name="email"><br><br>
    Password: <input type="password" name="password"><br><br>
    <button class="btn" name="login">Login</button>
</form>

<?php
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

   $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $data = mysqli_fetch_assoc($query);

if ($data && password_verify($password, $data['password'])) {
    $_SESSION['user'] = $data;
    header("Location: dashboard.php");
} else {
    echo "Login gagal!";
}
}
?>

</div>
</div>
<?php include 'footer.php'; ?>
</body>
</html>