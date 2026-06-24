<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if (!isset($_SESSION['user_id'])) {
    header('location: ../../index.php');
    exit();
}

require_once '../../controller/konseling.php';
require_once '../../controller/siswa.php';

$konseling = new Konseling();
$siswa = new Siswa();

$activePage = 'konseling';

$mode = isset($_GET['id']) ? 'edit' : 'tambah';
$idKonselingEdit = isset($_GET['id']) ? intval($_GET['id']) : null;

$dataEdit = [
    'tanggal_konseling' => '',
    'jenis_konseling' => '',
    'kasus' => '',
    'teknik_yang_digunakan' => '',
    'hasil_kesimpulan' => '',
    'rencana_tindak_lanjut' => ''
];

$siswaIds = [];
$peserta = [];

if ($mode === 'edit') {
    $dataKonseling = $konseling->getKonselingById($idKonselingEdit);

    if (!$dataKonseling) {
        echo "
        <script>
            alert('Data konseling tidak ditemukan!');
            window.location.href='konseling_siswa.php';
        </script>";
        exit();
    }

    $dataEdit = $dataKonseling;
    $peserta = $konseling->getSiswaByKonselingId($idKonselingEdit);

    foreach ($peserta as $p) {
        $siswaIds[] = $p['id_siswa'];
    }

    $jenisKonseling = $dataEdit['jenis_konseling'];
} else {
    $siswaIds = $_POST['siswa_ids'] ?? [];

    if (empty($siswaIds)) {
        echo "
        <script>
            alert('Pilih siswa terlebih dahulu!');
            window.location.href='pilih_siswa_konseling.php';
        </script>";
        exit();
    }

    foreach ($siswaIds as $id) {
        $dataSiswa = $siswa->getSiswaById($id);

        if ($dataSiswa) {
            $peserta[] = $dataSiswa;
        }
    }

    $jenisKonseling = count($peserta) > 1 ? 'kelompok' : 'individu';
}

if (isset($_POST['submit'])) {
    $bulanMap = [
        'Januari' => '01', 'Februari' => '02', 'Maret' => '03', 'April' => '04',
        'Mei' => '05', 'Juni' => '06', 'Juli' => '07', 'Agustus' => '08',
        'September' => '09', 'Oktober' => '10', 'November' => '11', 'Desember' => '12'
    ];
    $tglPost = trim($_POST['tanggal_konseling']);
    $tglParts = explode(' ', $tglPost);
    $tanggalDB = '';
    if (count($tglParts) === 3 && isset($bulanMap[$tglParts[1]])) {
        $tanggalDB = $tglParts[2] . '-' . $bulanMap[$tglParts[1]] . '-' . str_pad($tglParts[0], 2, '0', STR_PAD_LEFT);
    }

    $dataKonseling = [
        'tanggal_konseling' => $tanggalDB,
        'jenis_konseling' => $jenisKonseling,
        'kasus' => trim($_POST['kasus']),
        'teknik_yang_digunakan' => trim($_POST['teknik_yang_digunakan']),
        'hasil_kesimpulan' => trim($_POST['hasil_kesimpulan']),
        'rencana_tindak_lanjut' => trim($_POST['rencana_tindak_lanjut'])
    ];

    $uploadDir = __DIR__ . '/../../src/uploads/konseling/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $fileTmp = $_FILES['foto']['tmp_name'];
        $fileType = mime_content_type($fileTmp);

        if (in_array($fileType, $allowedTypes)) {
            $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $fileName = 'konseling_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $destPath = $uploadDir . $fileName;

            if (move_uploaded_file($fileTmp, $destPath)) {
                if ($mode === 'edit' && !empty($dataEdit['foto'])) {
                    $oldPath = $uploadDir . $dataEdit['foto'];
                    if (file_exists($oldPath)) {
                        unlink($oldPath);
                    }
                }
                $dataKonseling['foto'] = $fileName;
            }
        } else {
            echo "<script>alert('Tipe file tidak didukung. Gunakan JPEG, PNG, GIF, atau WebP.');</script>";
        }
    }

    if ($mode === 'edit' && isset($_POST['hapus_foto']) && $_POST['hapus_foto'] === '1') {
        if (!empty($dataEdit['foto'])) {
            $oldPath = $uploadDir . $dataEdit['foto'];
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
        }
        $dataKonseling['foto'] = null;
    }

    if ($mode === 'edit') {
        if ($konseling->updateKonseling($idKonselingEdit, $dataKonseling)) {
            echo "
            <script>
                alert('Data konseling berhasil diperbarui');
                window.location.href='konseling_siswa.php';
            </script>";
            exit();
        } else {
            echo "<script>alert('Data konseling gagal diperbarui');</script>";
        }
    } else {
        $idKonseling = $konseling->addKonseling($dataKonseling);

        if ($idKonseling) {
            foreach ($siswaIds as $idSiswa) {
                $konseling->addKonselingSiswa([
                    'konseling_id' => $idKonseling,
                    'siswa_id' => $idSiswa
                ]);
            }

            echo "
            <script>
                alert('Data konseling berhasil disimpan');
                window.location.href='konseling_siswa.php';
            </script>";
            exit();
        } else {
            echo "<script>alert('Data konseling gagal disimpan');</script>";
        }
    }
}

function e($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function tanggalIndonesia($tanggal) {
    $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $pecah = explode('-', $tanggal);
    return $pecah[2] . ' ' . $bulan[(int)$pecah[1]] . ' ' . $pecah[0];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $mode === 'edit' ? 'Edit Konseling' : 'Form Konseling' ?> | SI Bimbingan Konseling</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../src/style/sidebar.css">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f0f4f8;
            color: #1f2937;
        }

        .main {
            margin-left: 270px;
            padding: 35px;
            width: calc(100% - 270px);
            min-height: 100vh;
        }

        .header-text h1 {
            font-size: 26px;
            font-weight: 700;
            margin: 0;
            color: #000000;
        }

        .sub-text {
            font-size: 13px;
            opacity: .6;
            margin-top: 6px;
            margin-bottom: 20px;
        }

        .card {
            background: #ffffff;
            padding: 30px;
            border-radius: 18px;
            margin-top: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .badge {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .badge-individu {
            background: #eef2ff;
            color: #003c8c;
        }

        .badge-kelompok {
            background: #ecfdf5;
            color: #047857;
        }

        .peserta-box {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            padding: 18px;
            border-radius: 16px;
            margin-bottom: 24px;
        }

        .peserta-title {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .peserta-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .peserta-item {
            background: linear-gradient(135deg, #002856, #003c8c);
            color: #ffffff;
            padding: 9px 13px;
            border-radius: 999px;
            font-size: 13px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid #d1d5db;
            font-size: 14px;
            background: #ffffff;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #003c8c;
            box-shadow: 0 0 0 3px rgba(0,60,140,.12);
        }

        textarea {
            min-height: 110px;
            resize: vertical;
            line-height: 1.7;
        }

        .date-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .date-wrapper input[type="text"] {
            width: 100%;
            padding-right: 36px;
            cursor: pointer;
        }

        .date-icon {
            position: absolute;
            right: 12px;
            color: #6b7280;
            pointer-events: none;
            font-size: 15px;
        }

        .hidden-date {
            position: absolute;
            width: 1px;
            height: 1px;
            opacity: 0;
            pointer-events: none;
        }

        .btn-group {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 30px;
        }

        .btn {
            padding: 12px 20px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .btn-secondary {
            background: #e5e7eb;
            color: #111827;
        }

        .btn-primary {
            background: linear-gradient(135deg, #003c8c, #007a7a);
            color: #ffffff;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #002856, #005a4a);
        }
    </style>
</head>

<body>

<?php include '../layouts/sidebar.php'; ?>

<div class="main">
    <div class="header-text">
        <h1><?= $mode === 'edit' ? 'Edit Konseling' : 'Form Konseling' ?></h1>
        <div class="sub-text">
            <?= $mode === 'edit' ? 'Perbarui data konseling siswa' : 'Isi data konseling untuk siswa yang telah dipilih' ?>
        </div>
    </div>

    <div class="card">
        <form method="POST" enctype="multipart/form-data">

            <?php foreach ($siswaIds as $id): ?>
                <input type="hidden" name="siswa_ids[]" value="<?= e($id) ?>">
            <?php endforeach; ?>

            <span class="badge <?= $jenisKonseling === 'kelompok' ? 'badge-kelompok' : 'badge-individu' ?>">
                <?= ucfirst(e($jenisKonseling)) ?>
            </span>

            <div class="peserta-box">
                <div class="peserta-title">Peserta Konseling</div>

                <div class="peserta-list">
                    <?php foreach ($peserta as $p): ?>
                        <div class="peserta-item">
                            <?= e($p['nama']) ?> - <?= e($p['kelas']) ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="form-group">
                <label>Tanggal Konseling</label>
                <div class="date-wrapper">
                    <input
                        type="text"
                        id="tanggal_konseling"
                        name="tanggal_konseling"
                        value="<?= $dataEdit['tanggal_konseling'] ? tanggalIndonesia($dataEdit['tanggal_konseling']) : '' ?>"
                        placeholder="Contoh: 22 Juni 2026"
                        autocomplete="off"
                        required>
                    <i class="fa-regular fa-calendar date-icon" id="dateIcon"></i>
                    <input type="date" id="tglPicker" class="hidden-date">
                </div>
            </div>

            <div class="form-group">
                <label>Kasus</label>
                <textarea name="kasus" placeholder="Tuliskan kasus atau permasalahan siswa..." required><?= e($dataEdit['kasus']) ?></textarea>
            </div>

            <div class="form-group">
                <label>Teknik yang Digunakan</label>
                <textarea name="teknik_yang_digunakan" placeholder="Contoh: wawancara individual, konseling kelompok, observasi..."><?= e($dataEdit['teknik_yang_digunakan']) ?></textarea>
            </div>

            <div class="form-group">
                <label>Hasil Kesimpulan</label>
                <textarea name="hasil_kesimpulan" placeholder="Tuliskan hasil atau kesimpulan dari proses konseling..."><?= e($dataEdit['hasil_kesimpulan']) ?></textarea>
            </div>

            <div class="form-group">
                <label>Rencana Tindak Lanjut</label>
                <textarea name="rencana_tindak_lanjut" placeholder="Tuliskan tindak lanjut yang akan dilakukan..."><?= e($dataEdit['rencana_tindak_lanjut']) ?></textarea>
            </div>

            <div class="form-group">
                <label>Foto Kegiatan</label>

                <?php if ($mode === 'edit' && !empty($dataEdit['foto'])): ?>
                    <div style="margin-bottom:12px;">
                        <img src="../../src/uploads/konseling/<?= e($dataEdit['foto']) ?>"
                             style="max-width:280px;border-radius:12px;border:1px solid #e5e7eb;display:block;margin-bottom:10px;">
                        <label style="font-size:13px;font-weight:400;display:inline-flex;align-items:center;gap:6px;cursor:pointer;">
                            <input type="checkbox" name="hapus_foto" value="1" onchange="this.form.querySelector('.file-input-wrap').style.opacity=this.checked?'0.3':'1'">
                            Hapus foto
                        </label>
                    </div>
                <?php endif; ?>

                <div class="file-input-wrap">
                    <input type="file" name="foto" accept="image/jpeg,image/png,image/gif,image/webp"
                           style="padding:10px 0;width:100%;font-size:14px;font-family:'Poppins',sans-serif;">
                    <div style="font-size:12px;color:#6b7280;margin-top:4px;">Format: JPEG, PNG, GIF, WebP</div>
                </div>
            </div>

            <div class="btn-group">
                <a href="<?= $mode === 'edit' ? 'konseling_siswa.php' : 'pilih_siswa_konseling.php' ?>" class="btn btn-secondary">
                    Kembali
                </a>

                <button type="submit" name="submit" class="btn btn-primary">
                    <?= $mode === 'edit' ? 'Perbarui Konseling' : 'Simpan Konseling' ?>
                </button>
            </div>

        </form>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    var dateInput = document.getElementById('tanggal_konseling');
    var datePicker = document.getElementById('tglPicker');
    var dateIcon = document.getElementById('dateIcon');

    if (dateInput && datePicker) {
        datePicker.addEventListener('change', function() {
            if (this.value) {
                var p = this.value.split('-');
                var bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                dateInput.value = parseInt(p[2]) + ' ' + bulan[parseInt(p[1]) - 1] + ' ' + p[0];
            }
        });

        dateIcon.addEventListener('click', function() { datePicker.showPicker(); });
        dateInput.addEventListener('click', function() { datePicker.showPicker(); });
    }
});
</script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const btn = document.getElementById("sidebarCollapseBtn");

    if (!btn) return;

    if (localStorage.getItem("sidebarMini") === "yes") {
        document.body.classList.add("sidebar-mini");
    }

    btn.addEventListener("click", function() {
        document.body.classList.toggle("sidebar-mini");

        localStorage.setItem(
            "sidebarMini",
            document.body.classList.contains("sidebar-mini") ? "yes" : "no"
        );
    });
});
</script>

</body>
</html>