<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('location: ../../index.php');
    exit();
}

require_once '../../controller/perkembangan_siswa.php';
require_once '../../controller/siswa.php';

$perkembangan = new PerkembanganSiswa();
$siswa = new Siswa();

$mode = 'tambah';
$data = [
    'siswa_id' => '',
    'kelas_akhir' => '',
    'nilai_kerapihan' => 0,
    'nilai_kejujuran' => 0,
    'nilai_disiplin' => 0,
    'nilai_tanggung_jawab' => 0,
    'nilai_toleransi' => 0,
    'nilai_kerjasama' => 0,
    'nilai_sopansantun' => 0,
    'nilai_percayadiri' => 0,
    'keterangan' => '',
];
$idEdit = null;

if (isset($_GET['id'])) {
    $idEdit = (int) $_GET['id'];
    $row = $perkembangan->getPerkembanganById($idEdit);
    if ($row) {
        $mode = 'edit';
        $data = $row;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = [
        'siswa_id' => (int) $_POST['siswa_id'],
        'kelas_akhir' => $_POST['kelas_akhir'] ?? '',
        'nilai_kerapihan' => (int) ($_POST['nilai_kerapihan'] ?? 0),
        'nilai_kejujuran' => (int) ($_POST['nilai_kejujuran'] ?? 0),
        'nilai_disiplin' => (int) ($_POST['nilai_disiplin'] ?? 0),
        'nilai_tanggung_jawab' => (int) ($_POST['nilai_tanggung_jawab'] ?? 0),
        'nilai_toleransi' => (int) ($_POST['nilai_toleransi'] ?? 0),
        'nilai_kerjasama' => (int) ($_POST['nilai_kerjasama'] ?? 0),
        'nilai_sopansantun' => (int) ($_POST['nilai_sopansantun'] ?? 0),
        'nilai_percayadiri' => (int) ($_POST['nilai_percayadiri'] ?? 0),
        'keterangan' => $_POST['keterangan'] ?? '',
    ];

    if ($mode === 'edit') {
        $perkembangan->updatePerkembangan($idEdit, $input);
    } else {
        $perkembangan->addPerkembangan($input);
    }

    header('location: perkembangan_siswa.php');
    exit();
}

$daftarSiswa = $siswa->getAllSiswa();

if ($mode === 'edit') {
    $selectedSiswa = array_filter($daftarSiswa, function($s) {
        global $data;
        return $s['id_siswa'] == $data['siswa_id'];
    });
    $selectedSiswa = reset($selectedSiswa) ?: null;
} else {
    $selectedSiswa = null;
}

$daftarKelas = [
    ['kelas' => 'X - A'], ['kelas' => 'X - B'], ['kelas' => 'X - C'], ['kelas' => 'X - D'],
    ['kelas' => 'XI - A'], ['kelas' => 'XI - B'], ['kelas' => 'XI - C'], ['kelas' => 'XI - D'],
    ['kelas' => 'XII - A'], ['kelas' => 'XII - B'], ['kelas' => 'XII - C'],
];
$selectedKelas = $data['kelas_akhir'] ? ['kelas' => $data['kelas_akhir']] : null;

$activePage = 'perkembangan';

function e($value)
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $mode === 'edit' ? 'Edit' : 'Tambah' ?> Perkembangan Siswa | SI Bimbingan Konseling</title>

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
            padding: 35px;
            border-radius: 18px;
            margin-top: 25px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 8px;
        }

        .form-group select,
        .form-group input[type="text"],
        .form-group input[type="number"],
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #ccc;
            font-size: 15px;
            transition: .25s;
            background: #fff;
        }

        .form-group select:focus,
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #003c8c;
            box-shadow: 0 0 0 3px rgba(0, 60, 140, 0.12);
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
            background: #fff;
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

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .nilai-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            background: #fafbfd;
            border: 1px solid #eef0f5;
            border-radius: 14px;
            padding: 20px;
        }

        .nilai-grid .form-group {
            margin-bottom: 0;
        }

        .nilai-grid label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #8f93a8;
            margin-bottom: 6px;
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

        @media (max-width: 1100px) {
            .main {
                margin-left: 0;
                width: 100%;
                padding: 20px;
            }

            .card {
                padding: 20px;
            }

            .nilai-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <?php include '../layouts/sidebar.php'; ?>

    <div class="main">
        <div class="header-text">
            <h1><?= $mode === 'edit' ? 'Edit Perkembangan Siswa' : 'Tambah Perkembangan Siswa' ?></h1>
            <div class="sub-text">
                <?= $mode === 'edit' ? 'Perbarui data perkembangan karakter siswa' : 'Catat perkembangan karakter siswa baru' ?>
            </div>
        </div>

        <div class="card">
            <form method="POST" action="">

                <div class="form-row">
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

                    <div class="form-group">
                        <label for="kelas_search">Kelas Akhir</label>
                        <div class="search-select" id="kelasContainer">
                            <input
                                type="text"
                                id="kelas_search"
                                class="search-select-input"
                                placeholder="Cari kelas..."
                                autocomplete="off"
                                required>
                            <input type="hidden" id="kelas_akhir" name="kelas_akhir" value="<?= e($data['kelas_akhir']) ?>">
                            <div class="search-select-dropdown" id="kelasDropdown"></div>
                        </div>
                    </div>
                </div>

                <div class="nilai-grid">
                    <div class="form-group">
                        <label for="nilai_kerapihan">Kerapihan</label>
                        <input type="number" name="nilai_kerapihan" id="nilai_kerapihan" min="0" max="100" value="<?= e($data['nilai_kerapihan']) ?>">
                    </div>

                    <div class="form-group">
                        <label for="nilai_kejujuran">Kejujuran</label>
                        <input type="number" name="nilai_kejujuran" id="nilai_kejujuran" min="0" max="100" value="<?= e($data['nilai_kejujuran']) ?>">
                    </div>

                    <div class="form-group">
                        <label for="nilai_disiplin">Disiplin</label>
                        <input type="number" name="nilai_disiplin" id="nilai_disiplin" min="0" max="100" value="<?= e($data['nilai_disiplin']) ?>">
                    </div>

                    <div class="form-group">
                        <label for="nilai_tanggung_jawab">Tanggung Jawab</label>
                        <input type="number" name="nilai_tanggung_jawab" id="nilai_tanggung_jawab" min="0" max="100" value="<?= e($data['nilai_tanggung_jawab']) ?>">
                    </div>

                    <div class="form-group">
                        <label for="nilai_toleransi">Toleransi</label>
                        <input type="number" name="nilai_toleransi" id="nilai_toleransi" min="0" max="100" value="<?= e($data['nilai_toleransi']) ?>">
                    </div>

                    <div class="form-group">
                        <label for="nilai_kerjasama">Kerjasama</label>
                        <input type="number" name="nilai_kerjasama" id="nilai_kerjasama" min="0" max="100" value="<?= e($data['nilai_kerjasama']) ?>">
                    </div>

                    <div class="form-group">
                        <label for="nilai_sopansantun">Sopan Santun</label>
                        <input type="number" name="nilai_sopansantun" id="nilai_sopansantun" min="0" max="100" value="<?= e($data['nilai_sopansantun']) ?>">
                    </div>

                    <div class="form-group">
                        <label for="nilai_percayadiri">Percaya Diri</label>
                        <input type="number" name="nilai_percayadiri" id="nilai_percayadiri" min="0" max="100" value="<?= e($data['nilai_percayadiri']) ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="keterangan">Keterangan</label>
                    <textarea name="keterangan" id="keterangan"><?= e($data['keterangan']) ?></textarea>
                </div>

                <div class="btn-group">
                    <button type="submit" name="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan
                    </button>
                    <a href="perkembangan_siswa.php" class="btn btn-secondary">Batal</a>
                </div>

            </form>
        </div>
    </div>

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

        var siswaData = <?= json_encode($daftarSiswa) ?>;
        var selectedSiswa = <?= json_encode($selectedSiswa) ?>;
        var kelasData = <?= json_encode($daftarKelas) ?>;
        var selectedKelas = <?= json_encode($selectedKelas) ?>;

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
                containerId: 'kelasContainer',
                inputId: 'kelas_search',
                hiddenId: 'kelas_akhir',
                dropdownId: 'kelasDropdown',
                data: kelasData,
                selected: selectedKelas,
                valueKey: 'kelas',
                emptyText: 'Kelas tidak ditemukan',
                requiredMsg: 'Pilih kelas terlebih dahulu',
                renderItem: function(k) {
                    return k.kelas;
                },
                renderSelected: function(k) {
                    return k.kelas;
                },
                filterFn: function(k, q) {
                    return k.kelas.toLowerCase().includes(q);
                }
            });
        })();
    </script>

</body>

</html>
