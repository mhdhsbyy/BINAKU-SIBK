<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('location: ../../index.php');
    exit();
}

require_once '../konseling.php';

$konseling = new Konseling();

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "
    <script>
        alert('ID konseling tidak ditemukan!');
        window.history.back();
    </script>";
    exit();
}

$konseling->deleteFotoKonseling($id);
$konseling->deleteKonselingSiswaByKonselingId($id);

$delete = $konseling->deleteKonseling($id);

if ($delete) {
    echo "
    <script>
        alert('Data konseling berhasil dihapus!');
        window.location.href='../../views/konseling siswa/konseling_siswa.php';
    </script>";
} else {
    echo "
    <script>
        alert('Data konseling gagal dihapus!');
        window.history.back();
    </script>";
}