<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('location: ../../index.php');
    exit();
}

require_once '../perkembangan_siswa.php';

$perkembangan = new PerkembanganSiswa();

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "
    <script>
        alert('ID perkembangan tidak ditemukan!');
        window.history.back();
    </script>";
    exit();
}

$delete = $perkembangan->deletePerkembangan($id);

if ($delete) {
    echo "
    <script>
        alert('Data perkembangan siswa berhasil dihapus!');
        window.location.href='../../views/perkembangan siswa/perkembangan_siswa.php';
    </script>";
} else {
    echo "
    <script>
        alert('Data perkembangan siswa gagal dihapus!');
        window.history.back();
    </script>";
}
