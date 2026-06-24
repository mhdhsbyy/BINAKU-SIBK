<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('location: ../../index.php');
    exit();
}

require_once __DIR__ . '/../../models/database.php';

$db = new Database();
$userId = (int) $_SESSION['user_id'];

$passwordLama = $_POST['password_lama'] ?? '';
$passwordBaru = $_POST['password_baru'] ?? '';
$konfirmasi = $_POST['konfirmasi_password'] ?? '';

if (empty($passwordLama) || empty($passwordBaru) || empty($konfirmasi)) {
    header('location: ../../views/profile/profile.php?error=' . urlencode('Semua field password wajib diisi'));
    exit();
}

if ($passwordBaru !== $konfirmasi) {
    header('location: ../../views/profile/profile.php?error=' . urlencode('Password baru dan konfirmasi tidak cocok'));
    exit();
}

if (strlen($passwordBaru) < 6) {
    header('location: ../../views/profile/profile.php?error=' . urlencode('Password baru minimal 6 karakter'));
    exit();
}

$user = $db->table('guru_bk')->where(['id_gurubk' => $userId])->first();

if (!$user) {
    header('location: ../../views/profile/profile.php?error=' . urlencode('User tidak ditemukan'));
    exit();
}

if (!password_verify($passwordLama, $user['password'])) {
    header('location: ../../views/profile/profile.php?error=' . urlencode('Password lama salah'));
    exit();
}

$hashBaru = password_hash($passwordBaru, PASSWORD_DEFAULT);
$updated = $db->table('guru_bk')->where(['id_gurubk' => $userId])->update(['password' => $hashBaru]);

if ($updated !== false) {
    header('location: ../../views/profile/profile.php?success=' . urlencode('Password berhasil diganti'));
} else {
    header('location: ../../views/profile/profile.php?error=' . urlencode('Gagal mengganti password'));
}
