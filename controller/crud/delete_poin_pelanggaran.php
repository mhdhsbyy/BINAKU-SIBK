<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('location: ../../index.php');
    exit();
}

require_once __DIR__ . '/../../models/database.php';
require_once __DIR__ . '/../poin_pelanggaran.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    echo "<script>alert('ID tidak valid'); window.location.href='../../views/poin%20pelanggaran/poin_pelanggaran.php';</script>";
    exit();
}

$poinPelanggaran = new PoinPelanggaran();
$data = $poinPelanggaran->getPoinPelanggaranById($id);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan'); window.location.href='../../views/poin%20pelanggaran/poin_pelanggaran.php';</script>";
    exit();
}

if ($poinPelanggaran->deletePoinPelanggaran($id)) {
    echo "<script>alert('Data berhasil dihapus'); window.location.href='../../views/poin%20pelanggaran/poin_pelanggaran.php';</script>";
} else {
    echo "<script>alert('Data gagal dihapus'); window.location.href='../../views/poin%20pelanggaran/poin_pelanggaran.php';</script>";
}
