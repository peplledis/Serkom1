<?php
include "koneksi.php";

if (isset($_POST['tambah'])) {
    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    $alamat = $_POST['alamat'];

    $query = "INSERT INTO siswa (nis, nama, jurusan, alamat) VALUES ('$nis', '$nama', '$jurusan', '$alamat')";
    if ($koneksi->query($query)) {
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Gagal menambah data: " . $koneksi->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Siswa</title>
    <link rel="stylesheet" href="src/css/style6.css">
</head>
<body>

    <header>
            <div class="container">
                <div class="logo-container">
                    <img src="src/img/smkn-2-bandung-logo-vocational-school-indonesian-art-and-culture-institute-of-bandung-others-4a4f4934b6257a5b9b98b3113b920237 - Copy.png" alt="Logo SMKN 2 Bandung" class="logo-img">
                    <p class="logo-text">SMKN 2 BANDUNG</p>
                </div>
                <nav class="nav-menu">
                    <a href="HomePage.php">Beranda</a>
                    <a href="DataSiswa.php">Data Siswa</a>
                    <a href="#">Guru</a>
                    <a href="#">Jurusan</a>
                    <a href="login.php" class="login-btn">Logout</a>
                </nav>
            </div>
        </header>

    <div class="form-container">
        <h2>Tambah Data Siswa</h2>
        <form method="POST">
            <label>NIS</label>
            <input type="text" name="nis" required>

            <label>Nama</label>
            <input type="text" name="nama" required>

            <label>Jurusan</label>
            <input type="text" name="jurusan" required>

            <label>Alamat</label>
            <textarea name="alamat" required></textarea>

            <button type="submit" name="tambah" class="btn-submit">+ Tambah Siswa</button>
            <a href="dashboard.php" class="btn-cancel">Batal</a>
        </form>
    </div>

        <footer>
            <div class="footer-container">
                <p>© 2025 SMKN 2 Bandung | Sistem Informasi Manajemen Siswa</p>
            </div>
        </footer>

</body>
</html>
