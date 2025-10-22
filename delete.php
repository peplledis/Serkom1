<?php
include "koneksi.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM siswa WHERE id='$id'";
    if ($koneksi->query($query)) {
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Gagal menghapus data: " . $koneksi->error;
    }
} else {
    header("Location: dashboard.php");
    exit();
}
?>

