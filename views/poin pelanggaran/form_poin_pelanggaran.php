<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('location: ../../index.php');
    exit();
}

require_once '../../controller/poin_pelanggaran.php';
require_once '../../controller/siswa.php';
require_once '../../controller/pelanggaran.php';

$poinPelanggaran = new PoinPelanggaran();
$siswa = new Siswa();
$pelanggaran = new Pelanggaran();

$mode = 'tambah';
$id = null;

$data = [
    'id_poin' => '',
    'siswa_id' => '',
    'pelanggaran_id' => '',
    'tanggal_pelanggaran' => '',
    'keterangan' => ''
];

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = $poinPelanggaran->getPoinPelanggaranById($id);

    if ($result) {
        $data = $result;
        $mode = 'edit';
    } else {
        echo "<script>alert('Data tidak ditemukan'); window.location.href='poin_pelanggaran.php';</script>";
        exit();
    }
}

if (isset($_POST['submit'])) {
    $bulanMap = [
        'Januari' => '01', 'Februari' => '02', 'Maret' => '03', 'April' => '04',
        'Mei' => '05', 'Juni' => '06', 'Juli' => '07', 'Agustus' => '08',
        'September' => '09', 'Oktober' => '10', 'November' => '11', 'Desember' => '12'
    ];
    $tglPost = trim($_POST['tanggal_pelanggaran']);
    $tglParts = explode(' ', $tglPost);
    $tanggalDB = '';
    if (count($tglParts) === 3 && isset($bulanMap[$tglParts[1]])) {
        $tanggalDB = $tglParts[2] . '-' . $bulanMap[$tglParts[1]] . '-' . str_pad($tglParts[0], 2, '0', STR_PAD_LEFT);
    }

    $payload = [
        'siswa_id' => intval($_POST['siswa_id']),
        'pelanggaran_id' => intval($_POST['pelanggaran_id']),
        'tanggal_pelanggaran' => $tanggalDB,
        'keterangan' => trim($_POST['keterangan'] ?? '')
    ];

    if ($mode === 'edit') {
        if ($poinPelanggaran->updatePoinPelanggaran($id, $payload)) {
            echo "<script>alert('Data berhasil diperbarui'); window.location.href='poin_pelanggaran.php';</script>";
            exit();
        } else {
            echo "<script>alert('Data gagal diperbarui');</script>";
        }
    } else {
        if ($poinPelanggaran->addPoinPelanggaran($payload)) {
            echo "<script>alert('Data berhasil disimpan'); window.location.href='poin_pelanggaran.php';</script>";
            exit();
        } else {
            echo "<script>alert('Data gagal disimpan');</script>";
        }
    }
}

$daftarSiswa = $siswa->getAllSiswa();
$daftarPelanggaran = $pelanggaran->getAllPelanggaran();

function e($value)
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function tanggalIndonesia($tanggal)
{
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $pecah = explode('-', $tanggal);
    return $pecah[2] . ' ' . $bulan[(int)$pecah[1]] . ' ' . $pecah[0];
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $mode === 'edit' ? 'Edit Catatan Pelanggaran' : 'Catat Pelanggaran' ?> | SI Bimbingan Konseling</title>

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
            background: white;
            padding: 35px;
            border-radius: 18px;
            margin-top: 25px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #ccc;
            font-size: 15px;
            transition: .25s;
            background: white;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #003c8c;
            box-shadow: 0 0 0 3px rgba(0, 60, 140, 0.12);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .btn-group {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 30px;
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: linear-gradient(135deg, #003c8c, #007a7a);
            color: white;
            transition: .25s;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #002856, #005a4a);
        }

        .btn-secondary {
            background-color: #e5e7eb;
            color: #333;
        }

        .btn-secondary:hover {
            background-color: #d1d5db;
        }

        .btn-danger {
            background-color: #b91c1c;
            color: white;
            transition: .25s;
        }

        .btn-danger:hover {
            background-color: #991b1b;
        }

        .search-select {
            position: relative;
            width: 100%;
        }

        .search-select-input {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #ccc;
            font-size: 15px;
            transition: .25s;
            background: white;
        }

        .search-select-input:focus {
            outline: none;
            border-color: #003c8c;
            box-shadow: 0 0 0 3px rgba(0, 60, 140, 0.12);
        }

        .search-select-dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            max-height: 220px;
            overflow-y: auto;
            background: white;
            border: 1px solid #ddd;
            border-radius: 10px;
            margin-top: 4px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.1);
            z-index: 50;
            display: none;
        }

        .search-select-dropdown.active {
            display: block;
        }

        .search-select-item {
            padding: 10px 14px;
            cursor: pointer;
            font-size: 14px;
            border-bottom: 1px solid #f5f5f5;
            transition: .15s;
        }

        .search-select-item:last-child {
            border-bottom: none;
        }

        .search-select-item:hover,
        .search-select-item.highlighted {
            background: #f0f0f0;
        }

        .search-select-item .item-nisn {
            font-weight: 600;
            color: #333;
        }

        .search-select-item .item-nama {
            color: #555;
        }

        .search-select-item .item-kelas {
            color: #999;
            font-size: 12px;
        }

        .search-select-empty {
            padding: 14px;
            color: #999;
            text-align: center;
            font-size: 13px;
        }

        .date-wrapper {
            position: relative;
            width: 100%;
        }

        .date-wrapper input[type="text"] {
            width: 100%;
            padding: 12px 40px 12px 12px;
            border-radius: 10px;
            border: 1px solid #ccc;
            font-size: 15px;
            transition: .25s;
            background: white;
        }

        .date-wrapper input[type="text"]:focus {
            outline: none;
            border-color: #003c8c;
            box-shadow: 0 0 0 3px rgba(0, 60, 140, 0.12);
        }

        .date-icon {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            cursor: pointer;
            font-size: 16px;
            pointer-events: auto;
        }

        .date-icon:hover {
            color: #1a7a7a;
        }

        .hidden-date {
            position: absolute;
            width: 1px;
            height: 1px;
            opacity: 0;
            pointer-events: none;
        }
    </style>
</head>

<body>

    <?php include '../layouts/sidebar.php'; ?>

    <div class="main">
        <div class="header-text">
            <h1><?= $mode === 'edit' ? 'Edit Catatan Pelanggaran' : 'Catat Pelanggaran' ?></h1>
            <div class="sub-text">
                <?= $mode === 'edit' ? 'Perbarui data pelanggaran siswa di bawah ini' : 'Catat pelanggaran baru yang dilakukan siswa' ?>
            </div>
        </div>

        <div class="card">
            <form method="POST" action="">

                <div class="form-group">
                    <label for="siswa_search">Siswa</label>
                    <div class="search-select" id="siswaContainer">
                        <input
                            type="text"
                            id="siswa_search"
                            class="search-select-input"
                            placeholder="Cari nama / NISN siswa..."
                            autocomplete="off"
                            required>
                        <input type="hidden" id="siswa_id" name="siswa_id" value="<?= e($data['siswa_id']) ?>">
                        <div class="search-select-dropdown" id="siswaDropdown"></div>
                    </div>
                </div>

                <?php
                $selectedSiswa = null;
                if ($data['siswa_id']) {
                    $selectedSiswa = $siswa->getSiswaById($data['siswa_id']);
                }
                ?>

                <div class="form-group">
                    <label for="pelanggaran_search">Jenis Pelanggaran</label>
                    <div class="search-select" id="pelanggaranContainer">
                        <input
                            type="text"
                            id="pelanggaran_search"
                            class="search-select-input"
                            placeholder="Cari jenis pelanggaran..."
                            autocomplete="off"
                            required>
                        <input type="hidden" id="pelanggaran_id" name="pelanggaran_id" value="<?= e($data['pelanggaran_id']) ?>">
                        <div class="search-select-dropdown" id="pelanggaranDropdown"></div>
                    </div>
                </div>

                <?php
                $selectedPelanggaran = null;
                if ($data['pelanggaran_id']) {
                    $selectedPelanggaran = $pelanggaran->getPelanggaranById($data['pelanggaran_id']);
                }
                ?>

                <div class="form-group">
                    <label for="tanggal_pelanggaran">Tanggal Pelanggaran</label>
                    <div class="date-wrapper">
                        <input
                            type="text"
                            id="tanggal_pelanggaran"
                            name="tanggal_pelanggaran"
                            value="<?= tanggalIndonesia($data['tanggal_pelanggaran']) ?>"
                            placeholder="Contoh: 21 Juni 2026"
                            autocomplete="off"
                            required>
                        <i class="fa-regular fa-calendar date-icon" id="dateIcon"></i>
                        <input type="date" id="tanggal_picker" class="hidden-date">
                    </div>
                </div>

                <div class="form-group">
                    <label for="keterangan">Keterangan <span style="opacity:.5;font-weight:400;">(opsional)</span></label>
                    <textarea
                        id="keterangan"
                        name="keterangan"
                        placeholder="Deskripsi singkat kejadian..."><?= e($data['keterangan']) ?></textarea>
                </div>

                <div class="btn-group">
                    <?php if ($mode === 'edit'): ?>
                        <a href="../../controller/crud/delete_poin_pelanggaran.php?id=<?= $id ?>"
                           class="btn btn-danger"
                           onclick="return confirm('Apakah anda yakin ingin menghapus catatan pelanggaran ini?')">
                            <i class="fa-solid fa-trash"></i> Hapus
                        </a>
                    <?php endif; ?>

                    <a href="poin_pelanggaran.php" class="btn btn-secondary">
                        Batal
                    </a>

                    <button type="submit" name="submit" class="btn btn-primary">
                        <?= $mode === 'edit' ? 'Perbarui' : 'Simpan' ?>
                    </button>
                </div>

            </form>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var btn = document.getElementById("sidebarCollapseBtn");

            if (!btn) return;

            if (localStorage.getItem("sidebarMini") === "yes") {
                document.body.classList.add("sidebar-mini");
            }

            btn.addEventListener("click", function() {
                document.body.classList.toggle("sidebar-mini");

                localStorage.setItem(
                    "sidebarMini",
                    document.body.classList.contains("sidebar-mini") ?
                    "yes" :
                    "no"
                );
            });
        });

        var siswaData = <?= json_encode($daftarSiswa) ?>;
        var selectedSiswa = <?= json_encode($selectedSiswa) ?>;
        var pelanggaranData = <?= json_encode($daftarPelanggaran) ?>;
        var selectedPelanggaran = <?= json_encode($selectedPelanggaran) ?>;

        (function() {
            function makeSearchable(config) {
                var input = document.getElementById(config.inputId);
                var hidden = document.getElementById(config.hiddenId);
                var dropdown = document.getElementById(config.dropdownId);
                var data = config.data;
                var selected = config.selected;
                var renderItem = config.renderItem;
                var renderSelected = config.renderSelected || renderItem;
                var filterFn = config.filterFn;

                if (selected) {
                    input.value = renderSelected(selected);
                    hidden.value = selected[config.valueKey];
                }

                function renderItems(filter) {
                    var q = filter.toLowerCase().trim();
                    var matched = [];

                    if (!q) {
                        matched = data.slice(0, 20);
                    } else {
                        matched = data.filter(function(d) {
                            return filterFn(d, q);
                        });
                    }

                    if (matched.length === 0) {
                        dropdown.innerHTML = '<div class="search-select-empty">' + config.emptyText + '</div>';
                        dropdown.classList.add('active');
                        return;
                    }

                    var html = '';
                    for (var i = 0; i < matched.length; i++) {
                        html += '<div class="search-select-item" data-id="' + matched[i][config.valueKey] + '">' +
                            renderItem(matched[i]) +
                            '</div>';
                    }
                    dropdown.innerHTML = html;
                    dropdown.classList.add('active');

                    var items = dropdown.querySelectorAll('.search-select-item');
                    for (var j = 0; j < items.length; j++) {
                        items[j].addEventListener('click', function() {
                            selectItem(this);
                        });
                    }
                }

                function selectItem(el) {
                    input.value = el.textContent.trim();
                    hidden.value = el.dataset.id;
                    dropdown.classList.remove('active');
                    input.setCustomValidity('');
                }

                input.addEventListener('input', function() {
                    if (hidden.value) {
                        hidden.value = '';
                    }
                    renderItems(this.value);
                });

                input.addEventListener('focus', function() {
                    if (!this.value) {
                        renderItems('');
                    }
                });

                input.addEventListener('blur', function() {
                    setTimeout(function() {
                        dropdown.classList.remove('active');
                    }, 200);
                });

                input.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        dropdown.classList.remove('active');
                    }
                    if (e.key === 'Enter') {
                        var first = dropdown.querySelector('.search-select-item');
                        if (first) {
                            e.preventDefault();
                            selectItem(first);
                        }
                    }
                });

                document.addEventListener('click', function(e) {
                    var container = document.getElementById(config.containerId);
                    if (!container.contains(e.target)) {
                        dropdown.classList.remove('active');
                    }
                });

                var form = input.closest('form');
                form.addEventListener('submit', function(e) {
                    if (!hidden.value) {
                        input.setCustomValidity(config.requiredMsg);
                        input.reportValidity();
                        e.preventDefault();
                    }
                });
            }

            makeSearchable({
                containerId: 'siswaContainer',
                inputId: 'siswa_search',
                hiddenId: 'siswa_id',
                dropdownId: 'siswaDropdown',
                data: siswaData,
                selected: selectedSiswa,
                valueKey: 'id_siswa',
                emptyText: 'Siswa tidak ditemukan',
                requiredMsg: 'Pilih siswa terlebih dahulu',
                renderItem: function(s) {
                    return '<div><span class="item-nisn">' + s.nisn + '</span> - <span class="item-nama">' + s.nama + '</span></div><div class="item-kelas">' + s.kelas + '</div>';
                },
                renderSelected: function(s) {
                    return s.nisn + ' - ' + s.nama + ' (' + s.kelas + ')';
                },
                filterFn: function(s, q) {
                    return s.nisn.toLowerCase().includes(q) ||
                           s.nama.toLowerCase().includes(q) ||
                           s.kelas.toLowerCase().includes(q);
                }
            });

            makeSearchable({
                containerId: 'pelanggaranContainer',
                inputId: 'pelanggaran_search',
                hiddenId: 'pelanggaran_id',
                dropdownId: 'pelanggaranDropdown',
                data: pelanggaranData,
                selected: selectedPelanggaran,
                valueKey: 'id_pelanggaran',
                emptyText: 'Pelanggaran tidak ditemukan',
                requiredMsg: 'Pilih jenis pelanggaran terlebih dahulu',
                renderItem: function(p) {
                    return '<div><span class="item-nisn">' + p.nama_pelanggaran + '</span> <span style="color:#999;font-size:13px;">(' + p.poin + ' Poin)</span></div>';
                },
                renderSelected: function(p) {
                    return p.nama_pelanggaran + ' (' + p.poin + ' Poin)';
                },
                filterFn: function(p, q) {
                    return p.nama_pelanggaran.toLowerCase().includes(q);
                }
            });
        })();

        (function() {
            var dateInput = document.getElementById('tanggal_pelanggaran');
            var datePicker = document.getElementById('tanggal_picker');
            var dateIcon = document.getElementById('dateIcon');

            var bulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

            function toIndo(ymd) {
                if (!ymd) return '';
                var p = ymd.split('-');
                return p[2] + ' ' + bulan[parseInt(p[1])] + ' ' + p[0];
            }

            function toYmd(indo) {
                var parts = indo.trim().split(' ');
                if (parts.length !== 3) return '';
                var hari = parts[0];
                var bln = parts[1];
                var tahun = parts[2];
                var idx = bulan.indexOf(bln);
                if (idx === -1 || isNaN(hari) || isNaN(tahun)) return '';
                return tahun + '-' + String(idx).padStart(2, '0') + '-' + String(hari).padStart(2, '0');
            }

            datePicker.addEventListener('change', function() {
                if (this.value) {
                    dateInput.value = toIndo(this.value);
                }
            });

            dateIcon.addEventListener('click', function() {
                datePicker.showPicker();
            });

            dateInput.addEventListener('click', function() {
                datePicker.showPicker();
            });
        })();
    </script>

</body>

</html>
