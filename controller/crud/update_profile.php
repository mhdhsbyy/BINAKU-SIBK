<?php
$logFile = __DIR__ . '/../../debug_log.txt';
file_put_contents($logFile, "=== New request at " . date('Y-m-d H:i:s') . " ===\n", FILE_APPEND);
file_put_contents($logFile, "POST: " . json_encode($_POST) . "\n", FILE_APPEND);
file_put_contents($logFile, "FILES: " . json_encode($_FILES) . "\n", FILE_APPEND);

session_start();

if (!isset($_SESSION['user_id'])) {
    header('location: ../../index.php');
    exit();
}

require_once __DIR__ . '/../../models/database.php';

$db = new Database();
$userId = (int) $_SESSION['user_id'];

$first_name = trim($_POST['first_name'] ?? '');
$last_name = trim($_POST['last_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$jenis_kelamin = trim($_POST['jenis_kelamin'] ?? '');
$no_telp = trim($_POST['no_telp'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');

if (empty($first_name) || empty($last_name) || empty($email)) {
    header('location: ../../views/profile/profile.php?error=' . urlencode('Nama dan email wajib diisi'));
    exit();
}

$data = [
    'first_name' => $first_name,
    'last_name' => $last_name,
    'email' => $email,
    'jenis_kelamin' => $jenis_kelamin,
    'no_telp' => $no_telp,
    'alamat' => $alamat
];

if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $fileType = $_FILES['foto']['type'];

    if (!in_array($fileType, $allowed)) {
        header('location: ../../views/profile/profile.php?error=' . urlencode('Tipe file harus JPEG, PNG, GIF, atau WebP'));
        exit();
    }

    $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
    $fileName = 'user_' . $userId . '_' . time() . '.' . $ext;
    $uploadDir = __DIR__ . '/../../src/uploads/profile/';

    if (!is_dir($uploadDir)) {
        @mkdir($uploadDir, 0755, true);
    }

    if (move_uploaded_file($_FILES['foto']['tmp_name'], $uploadDir . $fileName)) {
        $old = $db->table('guru_bk')->where(['id_gurubk' => $userId])->first();
        if ($old && !empty($old['foto']) && file_exists($uploadDir . $old['foto'])) {
            @unlink($uploadDir . $old['foto']);
        }
        $data['foto'] = $fileName;
        $_SESSION['foto'] = $fileName;
    } else {
        header('location: ../../views/profile/profile.php?error=' . urlencode('Gagal mengupload foto'));
        exit();
    }
}

$logFile = __DIR__ . '/../../debug_log.txt';
file_put_contents($logFile, "Step 1: Data prepared\n", FILE_APPEND);
file_put_contents($logFile, "SQL: UPDATE guru_bk SET " . implode(', ', array_keys($data)) . " WHERE id_gurubk = $userId\n", FILE_APPEND);

$updated = $db->table('guru_bk')->where(['id_gurubk' => $userId])->update($data);

file_put_contents($logFile, "Step 2: Update result = " . var_export($updated, true) . "\n", FILE_APPEND);

if ($updated !== false) {
    $_SESSION['first_name'] = $first_name;
    $_SESSION['last_name'] = $last_name;
    $_SESSION['nama_lengkap'] = $first_name . ' ' . $last_name;
    header('location: ../../views/profile/profile.php?success=' . urlencode('Profile berhasil diperbarui'));
} else {
    header('location: ../../views/profile/profile.php?error=' . urlencode('Gagal menyimpan perubahan'));
}
