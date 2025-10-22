<?php
include "koneksi.php";

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = $_GET['id'];
$result = $koneksi->query("SELECT * FROM siswa WHERE id='$id'");
$row = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    $alamat = $_POST['alamat'];

    $update = "UPDATE siswa SET nis='$nis', nama='$nama', jurusan='$jurusan', alamat='$alamat' WHERE id='$id'";
    if ($koneksi->query($update)) {
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Gagal mengupdate data: " . $koneksi->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Siswa</title>
    <link rel="stylesheet" href="src/css/style4.css">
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

<main class="main-content">
    <div class="form-card">
        <h2>Edit Data Siswa</h2>
        <form method="POST" class="edit-form">
            <div class="form-group">
                <label for="nis">NIS</label>
                <input type="text" id="nis" name="nis" value="<?= $row['nis']; ?>" required>
            </div>

            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" value="<?= $row['nama']; ?>" required>
            </div>

            <div class="form-group">
                <label for="jurusan">Jurusan</label>
                <input type="text" id="jurusan" name="jurusan" value="<?= $row['jurusan']; ?>" required>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat" rows="4" required><?= $row['alamat']; ?></textarea>
            </div>

            <div class="button-group">
                <button type="submit" name="update" class="btn-submit">Simpan Perubahan</button>
                <a href="dashboard.php" class="btn-cancel">Batal</a>
            </div>
        </form>
    </div>
</main>

<footer>
    <div class="footer-container">
        <p>© 2025 SMKN 2 Bandung | Sistem Informasi Manajemen Siswa</p>
    </div>
</footer>

</body>
</html>
