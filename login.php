<?php
session_start();
include("koneksi.php");

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username' AND password='$password'");
    $cek = mysqli_num_rows($query);

    if ($cek > 0) {
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - Sistem Informasi Manajemen Siswa</title>
    <link rel="stylesheet" href="src/css/style2.css" />
</head>
<body>
    <header>
        <div class="container">
            <div class="logo-container">
                <img src="src/img/smkn-2-bandung-logo-vocational-school-indonesian-art-and-culture-institute-of-bandung-others-4a4f4934b6257a5b9b98b3113b920237 - Copy.png" 
                    alt="Logo SMKN 2 Bandung" class="logo-img">
                <p class="logo-text">SMKN 2 BANDUNG</p>
            </div>
            <nav class="nav-menu">
                <a href="HomePage.php">Beranda</a>
                <a href="DataSiswa.php">Data Siswa</a>
                <a href="#">Guru</a>
                <a href="#">Jurusan</a>
                <a href="login.php" class="login-btn">Login</a>
            </nav>
        </div>
    </header>

    <main>
        <div class="login-container">
            <div class="login-card">
                <h2>Login Admin</h2>
                <p class="subtitle">Sistem Informasi Manajemen Siswa</p>

                <?php if (!empty($error)) : ?>
                    <p style="color: red; font-size: 14px; margin-bottom: 10px;"><?= $error ?></p>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" placeholder="Masukkan Username" required />
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Masukkan Password" required />
                    </div>

                    <button type="submit" class="btn" name="login">Masuk</button>
                </form>

                <div class="footer-text">
                    © 2025 SMKN 2 Bandung <br>
                    Sistem Informasi Manajemen Siswa
                </div>
            </div>
        </div>
    </main>

</body>
</html>
