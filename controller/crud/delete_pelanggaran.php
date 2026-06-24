<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('location: ../../index.php');
    exit();
}

require_once '../pelanggaran.php';

$pelanggaran = new Pelanggaran();

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "
    <script>
        alert('ID pelanggaran tidak ditemukan!');
        window.history.back();
    </script>";
    exit();
}

$delete = $pelanggaran->deletePelanggaran($id);

if ($delete) {
    echo "
    <script>
        alert('Data pelanggaran berhasil dihapus!');
        window.location.href='../../views/poin pelanggaran/master_pelanggaran.php';
    </script>";
} else {
    echo "
    <script>
        alert('Data pelanggaran gagal dihapus!');
        window.history.back();
    </script>";
}
