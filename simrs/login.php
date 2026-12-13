<?php
session_start();
include 'config/koneksi.php';

$pesan = "";

if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = trim($_POST['password']);

    $query = mysqli_query($conn, "SELECT * FROM admin WHERE username = '$username'");

    if (mysqli_num_rows($query) > 0) {

        $admin = mysqli_fetch_assoc($query);

        if (password_verify($password, $admin['password'])) {

            $_SESSION['id_admin'] = $admin['id_admin'];
            $_SESSION['nama_admin'] = $admin['nama_admin'];

            header("Location: dashboard.php");
            exit;

        } else {
            $pesan = "Password yang kamu masukkan salah!";
        }

    } else {
        $pesan = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Haromaini Medika</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="login-container">

    <div class="login-card">

        <h2>✚ HAROMAINI</h2>
        <p>MEDIKA HOSPITAL</p>

        <h3>Login Administrator</h3>

        <?php if ($pesan != "") : ?>
            <p style="color:red;">
                <?= htmlspecialchars($pesan) ?>
            </p>
        <?php endif; ?>

        <form method="POST">

            <input type="text" name="username"
                   placeholder="Username" required>

            <input type="password" name="password"
                   placeholder="Password" required>

            <button type="submit" name="login">
                Masuk
            </button>

        </form>

        <small>RS Haromaini Medika</small>

    </div>

</div>

</body>
</html>