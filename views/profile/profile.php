<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('location: ../../index.php');
    exit();
}

require_once __DIR__ . '/../../models/database.php';

$db = new Database();
$user = $db->table('guru_bk')->where(['id_gurubk' => $_SESSION['user_id']])->first();

if (!$user) {
    header('location: ../../index.php');
    exit();
}

$activePage = 'profile';

function tanggalIndonesia($tanggal) {
    $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $pecah = explode('-', $tanggal);
    return $pecah[2] . ' ' . $bulan[(int)$pecah[1]] . ' ' . $pecah[0];
}
$tglBuat = tanggalIndonesia(explode(' ', $user['created_at'])[0]);

$foto = !empty($user['foto']) ? '../../src/uploads/profile/' . htmlspecialchars($user['foto']) : '../../src/assets/images/default_avatar.svg';

$successMsg = $_GET['success'] ?? '';
$errorMsg = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile | SI Bimbingan Konseling</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../src/style/sidebar.css">
    <style>
        * { font-family: 'Poppins', sans-serif; box-sizing: border-box; }
        body { margin: 0; background: #f0f4f8; color: #1f2937; }
        .main { margin-left: 270px; padding: 35px; width: calc(100% - 270px); min-height: 100vh; }
        .header-text h1 { font-size: 26px; font-weight: 700; margin: 0; color: #000000; }
        .sub-text { font-size: 13px; opacity: .6; margin-top: 6px; margin-bottom: 20px; }
        .card { background: #fff; border-radius: 18px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); padding: 30px; margin-top: 25px; }
        .profile-header { display: flex; align-items: center; gap: 30px; margin-bottom: 30px; flex-wrap: wrap; }
        .avatar-wrap { position: relative; width: 130px; height: 130px; border-radius: 50%; overflow: hidden; flex-shrink: 0; border: 4px solid #e5e7eb; }
        .avatar-wrap img { width: 100%; height: 100%; object-fit: cover; }
        .avatar-overlay { position: absolute; inset: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; opacity: 0; transition: .25s; cursor: pointer; border-radius: 50%; }
        .avatar-overlay:hover { opacity: 1; }
        .avatar-overlay i { color: #fff; font-size: 24px; }
        .profile-info h2 { margin: 0; font-size: 22px; font-weight: 700; }
        .profile-info .role { font-size: 13px; color: #6b7280; margin-top: 4px; }
        .profile-info .member-since { font-size: 12px; color: #9ca3af; margin-top: 4px; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .info-group { display: flex; flex-direction: column; gap: 4px; }
        .info-group.full { grid-column: 1 / -1; }
        .info-group label { font-size: 11px; color: #8f93a8; text-transform: uppercase; letter-spacing: 0.8px; font-weight: 600; }
        .info-group input, .info-group textarea { padding: 12px 14px; border: 1px solid #e5e7eb; border-radius: 10px; font-size: 14px; font-family: 'Poppins', sans-serif; background: #f9fafb; outline: none; transition: .25s; }
        .info-group input:focus, .info-group textarea:focus { border-color: #003c8c; box-shadow: 0 0 0 3px rgba(0,60,140,.12); }
        .info-group input:disabled { background: #f3f4f6; color: #6b7280; }
        .info-group textarea { resize: vertical; min-height: 80px; }
        .btn-group { display: flex; gap: 12px; margin-top: 25px; flex-wrap: wrap; }
        .btn-primary { padding: 12px 24px; background: linear-gradient(135deg, #003c8c, #007a7a); color: #fff; border: none; border-radius: 12px; font-size: 14px; font-weight: 600; cursor: pointer; transition: .25s; font-family: 'Poppins', sans-serif; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; }
        .btn-primary:hover { background: linear-gradient(135deg, #002856, #005a4a); }
        .btn-secondary { padding: 12px 24px; background: #f3f4f6; color: #374151; border: none; border-radius: 12px; font-size: 14px; font-weight: 600; cursor: pointer; transition: .25s; font-family: 'Poppins', sans-serif; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; }
        .btn-secondary:hover { background: #e5e7eb; }
        .btn-back { display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; background: linear-gradient(135deg, #003c8c, #007a7a); color: #fff; border-radius: 12px; font-size: 14px; font-weight: 600; text-decoration: none; transition: .25s; }
        .btn-back:hover { background: linear-gradient(135deg, #002856, #005a4a); }
        .hidden-file { display: none; }
        .section-title { font-size: 16px; font-weight: 600; margin: 30px 0 15px; padding-bottom: 10px; border-bottom: 1px solid #eef0f5; }
        .success-msg { padding: 12px 18px; background: #dcfce7; color: #166534; border-radius: 10px; font-size: 14px; margin-bottom: 20px; display: none; align-items: center; gap: 8px; }
        .success-msg.show { display: flex; }
        .error-msg { padding: 12px 18px; background: #fee2e2; color: #991b1b; border-radius: 10px; font-size: 14px; margin-bottom: 20px; display: none; align-items: center; gap: 8px; }
        .error-msg.show { display: flex; }
        @media (max-width: 768px) { .info-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <?php include '../layouts/sidebar.php'; ?>
    <div class="main">
        <div style="display:flex; justify-content:space-between; align-items:flex-start;">
            <div class="header-text">
                <h1>Profile</h1>
                <div class="sub-text">Informasi akun dan pengaturan</div>
            </div>
            <a href="../dashboard/dashboard.php" class="btn-back">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="success-msg <?= $successMsg ? 'show' : '' ?>"><i class="fa-solid fa-check-circle"></i> <?= htmlspecialchars($successMsg) ?></div>
        <div class="error-msg <?= $errorMsg ? 'show' : '' ?>"><i class="fa-solid fa-exclamation-circle"></i> <?= htmlspecialchars($errorMsg) ?></div>

        <div class="card">
            <form id="profileForm" method="POST" enctype="multipart/form-data" action="../../controller/crud/update_profile.php">
                <input type="hidden" name="action" value="update_info">
                <div class="profile-header">
                    <div class="avatar-wrap" id="avatarWrap">
                        <img src="<?= $foto ?>" alt="Avatar" id="avatarImg">
                        <div class="avatar-overlay" id="avatarOverlay">
                            <i class="fa-solid fa-camera"></i>
                        </div>
                        <input type="file" name="foto" id="fotoInput" class="hidden-file" accept="image/*">
                    </div>
                    <div class="profile-info">
                        <h2><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></h2>
                        <div class="role">Guru BK — <?= htmlspecialchars($user['nidn']) ?></div>
                        <div class="member-since">Bergabung sejak <?= $tglBuat ?></div>
                    </div>
                </div>

                <div class="section-title">Informasi Akun</div>
                <div class="info-grid">
                    <div class="info-group">
                        <label>NIDN</label>
                        <input type="text" value="<?= htmlspecialchars($user['nidn']) ?>" disabled>
                    </div>
                    <div class="info-group">
                        <label>Username</label>
                        <input type="text" value="<?= htmlspecialchars($user['username']) ?>" disabled>
                    </div>
                    <div class="info-group">
                        <label>Nama Depan</label>
                        <input type="text" name="first_name" value="<?= htmlspecialchars($user['first_name']) ?>" required>
                    </div>
                    <div class="info-group">
                        <label>Nama Belakang</label>
                        <input type="text" name="last_name" value="<?= htmlspecialchars($user['last_name']) ?>" required>
                    </div>
                    <div class="info-group">
                        <label>Email</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                    </div>
                    <div class="info-group">
                        <label>Jenis Kelamin</label>
                        <input type="text" name="jenis_kelamin" value="<?= htmlspecialchars($user['jenis_kelamin']) ?>">
                    </div>
                    <div class="info-group">
                        <label>No. Telepon</label>
                        <input type="text" name="no_telp" value="<?= htmlspecialchars($user['no_telp'] ?? '') ?>">
                    </div>
                    <div class="info-group">
                        <label>Alamat</label>
                        <input type="text" name="alamat" value="<?= htmlspecialchars($user['alamat'] ?? '') ?>">
                    </div>
                </div>
                <div class="btn-group">
                    <button type="submit" class="btn-primary"><i class="fa-solid fa-save"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>

        <div class="card">
            <div class="section-title">Ganti Password</div>
            <form id="passwordForm" method="POST" action="../../controller/crud/change_password.php">
                <div class="info-grid">
                    <div class="info-group">
                        <label>Password Lama</label>
                        <input type="password" name="password_lama" required minlength="6">
                    </div>
                    <div class="info-group">
                        <label>Password Baru</label>
                        <input type="password" name="password_baru" required minlength="6">
                    </div>
                    <div class="info-group">
                        <label>Konfirmasi Password Baru</label>
                        <input type="password" name="konfirmasi_password" required minlength="6">
                    </div>
                </div>
                <div class="btn-group">
                    <button type="submit" class="btn-primary"><i class="fa-solid fa-key"></i> Ganti Password</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('avatarOverlay').addEventListener('click', function() {
            document.getElementById('fotoInput').click();
        });

        document.getElementById('fotoInput').addEventListener('change', function() {
            if (this.files && this.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('avatarImg').src = e.target.result;
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const btn = document.getElementById("sidebarCollapseBtn");
            if (!btn) return;
            if (localStorage.getItem("sidebarMini") === "yes") document.body.classList.add("sidebar-mini");
            btn.addEventListener("click", function() {
                document.body.classList.toggle("sidebar-mini");
                localStorage.setItem("sidebarMini", document.body.classList.contains("sidebar-mini") ? "yes" : "no");
            });
        });
    </script>
</body>
</html>
