<?php
    require_once '../siswa.php';
    // Ambil ID dari URL
    if (isset($_GET['id'])) {
        $id = intval($_GET['id']); // konversi ke integer
    } else {
        die("ID siswa tidak ditemukan.");
    }
    $siswa = new Siswa();
    $siswa->deleteSiswa($id);
    echo "<script>alert('Data Berhasil Dihapus'); window.location.href='../../views/kelola siswa/kelola_siswa.php';</script>";
?>