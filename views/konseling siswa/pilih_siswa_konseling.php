<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('location: ../../index.php');
    exit();
}

require_once '../../controller/siswa.php';

$siswa = new Siswa();
$limit = 10;

$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;

if ($page < 1) {
    $page = 1;
}

$offset = ($page - 1) * $limit;

$totalData = $siswa->getTotalSiswa();
$totalPage = ceil($totalData / $limit);

$datas = $siswa->getSiswaPagination($limit, $offset);

$activePage = 'konseling';

function e($value)
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Pilih Siswa Konseling | SI Bimbingan Konseling</title>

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
            padding: 25px;
            border-radius: 18px;
            margin-top: 25px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .toolbar {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 22px;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 10px;
            flex: 1;
            background: #f3f4f6;
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid transparent;
        }

        .search-box:focus-within {
            background: #ffffff;
            border-color: #003c8c;
            box-shadow: 0 0 0 3px rgba(0, 60, 140, .12);
        }

        .search-box input {
            flex: 1;
            border: none;
            background: transparent;
            font-size: 14px;
        }

        .search-box input:focus {
            outline: none;
        }

        .class-filter {
            padding: 12px 14px;
            border-radius: 12px;
            background: #f3f4f6;
            border: 1px solid transparent;
            font-size: 14px;
            width: 200px;
        }

        .class-filter:focus {
            outline: none;
            background: #ffffff;
            border-color: #003c8c;
            box-shadow: 0 0 0 3px rgba(0, 60, 140, .12);
        }

        .selected-box {
            background: linear-gradient(135deg, #002856, #003c8c, #005a4a);
            color: #ffffff;
            padding: 16px 18px;
            border-radius: 16px;
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }

        .selected-box strong {
            font-size: 15px;
        }

        .selected-box span {
            font-size: 13px;
            opacity: .8;
        }

        .btn-submit {
            border: none;
            background: #ffffff;
            color: #111827;
            padding: 11px 16px;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .25s;
        }

        .btn-submit:hover {
            background: #e5e7eb;
        }

        .btn-submit:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        .table-wrapper {
            overflow-x: auto;
            width: 100%;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #ffffff;
            border-radius: 18px;
            overflow: hidden;
            text-align: center;
        }

        table thead {
            background: linear-gradient(135deg, #1e293b, #334155);
            color: #ffffff;
        }

        table th,
        table td {
            padding: 14px;
            font-size: 14px;
            vertical-align: middle;
        }

        table tbody tr {
            border-bottom: 1px solid #f1f5f9;
            transition: .2s;
        }

        table tbody tr:hover {
            background: #f8fafc;
        }

        .check-cell input {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .page-actions {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 20px;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 18px;
            background: linear-gradient(135deg, #003c8c, #007a7a);
            color: #ffffff;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: .25s;
        }

        .btn-back:hover {
            background: linear-gradient(135deg, #002856, #005a4a);
        }

        .page-actions {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 20px;
        }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .page-btn {
            padding: 9px 13px;
            border-radius: 10px;
            background: #f3f4f6;
            color: #374151;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: .25s;
        }

        .page-btn:hover {
            background: #e5e7eb;
        }

        .page-btn.active {
            background: #003c8c;
            color: #ffffff;
        }
    </style>
</head>

<body>

    <?php include '../layouts/sidebar.php'; ?>

    <div class="main">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">

            <div class="header-text">
                <h1>Pilih Siswa Konseling</h1>
                <div class="sub-text">
                    Pilih satu siswa untuk konseling individu atau beberapa siswa untuk konseling kelompok
                </div>
            </div>

            <div class="page-actions">
                <a href="konseling_siswa.php" class="btn-back">
                    <i class="fa-solid fa-arrow-left"></i>
                    Kembali
                </a>
            </div>

        </div>


        <div class="card">
            <form method="POST" action="form_konseling.php" id="formPilihSiswa">

                <div class="selected-box">
                    <div>
                        <strong><span id="selectedCount">0</span> siswa dipilih</strong><br>
                        <span id="selectedInfo">Pilih minimal 1 siswa untuk melanjutkan</span>
                    </div>

                    <button type="submit" class="btn-submit" id="btnLanjut" disabled>
                        Buat Konseling
                    </button>
                </div>

                <div class="toolbar">
                    <div class="search-box">
                        <i class="fa-solid fa-search"></i>
                        <input type="text" id="searchInput" placeholder="Cari NISN atau nama siswa ...">
                    </div>

                    <select class="class-filter" id="classFilter">
                        <option value="semua kelas">Semua Kelas</option>
                        <option value="x - a">X - A</option>
                        <option value="x - b">X - B</option>
                        <option value="x - c">X - C</option>
                        <option value="x - d">X - D</option>
                        <option value="xi - a">XI - A</option>
                        <option value="xi - b">XI - B</option>
                        <option value="xi - c">XI - C</option>
                        <option value="xi - d">XI - D</option>
                        <option value="xii - a">XII - A</option>
                        <option value="xii - b">XII - B</option>
                        <option value="xii - c">XII - C</option>
                    </select>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Pilih</th>
                                <th>No</th>
                                <th>NISN</th>
                                <th>Nama</th>
                                <th>Kelas</th>
                                <th>Jenis Kelamin</th>
                                <th>No. Telp Orang Tua</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $i = $offset + 1; ?>
                            <?php foreach ($datas as $data): ?>
                                <tr>
                                    <td class="check-cell">
                                        <input
                                            type="checkbox"
                                            name="siswa_ids[]"
                                            value="<?= e($data['id_siswa']) ?>"
                                            class="siswa-check"
                                            data-name="<?= e($data['nama']) ?>">
                                    </td>
                                    <td><?= $i ?></td>
                                    <td><?= e($data['nisn']) ?></td>
                                    <td><?= e($data['nama']) ?></td>
                                    <td><?= e($data['kelas']) ?></td>
                                    <td><?= e($data['jenis_kelamin']) ?></td>
                                    <td><?= e($data['no_telp_ortu']) ?></td>
                                </tr>
                                <?php $i++; ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="pagination">

                    <?php if ($page > 1): ?>
                        <a href="?page=<?= $page - 1 ?>" class="page-btn">
                            <i class="fa-solid fa-chevron-left"></i> Prev
                        </a>
                    <?php endif; ?>

                    <?php for ($p = 1; $p <= $totalPage; $p++): ?>
                        <a href="?page=<?= $p ?>"
                            class="page-btn <?= $p == $page ? 'active' : '' ?>">
                            <?= $p ?>
                        </a>
                    <?php endfor; ?>

                    <?php if ($page < $totalPage): ?>
                        <a href="?page=<?= $page + 1 ?>" class="page-btn">
                            Next <i class="fa-solid fa-chevron-right"></i>
                        </a>
                    <?php endif; ?>

                </div>

            </form>
        </div>
    </div>

    <script>
        const searchInput = document.getElementById('searchInput');
        const classFilter = document.getElementById('classFilter');
        const checks = document.querySelectorAll('.siswa-check');
        const selectedCount = document.getElementById('selectedCount');
        const selectedInfo = document.getElementById('selectedInfo');
        const btnLanjut = document.getElementById('btnLanjut');

        function updateSelected() {
            const selected = Array.from(checks).filter(check => check.checked);
            selectedCount.textContent = selected.length;

            if (selected.length === 0) {
                selectedInfo.textContent = 'Pilih minimal 1 siswa untuk melanjutkan';
                btnLanjut.disabled = true;
            } else if (selected.length === 1) {
                selectedInfo.textContent = 'Konseling individu: ' + selected[0].dataset.name;
                btnLanjut.disabled = false;
            } else {
                selectedInfo.textContent = 'Konseling kelompok dengan ' + selected.length + ' peserta';
                btnLanjut.disabled = false;
            }
        }

        checks.forEach(check => {
            check.addEventListener('change', updateSelected);
        });

        function filterTable() {
            const keyword = searchInput.value.toLowerCase().trim();
            const kelas = classFilter.value.toLowerCase().trim();
            const rows = document.querySelectorAll('table tbody tr');

            rows.forEach(row => {
                const nisn = row.querySelector('td:nth-child(3)')?.textContent.toLowerCase() || '';
                const nama = row.querySelector('td:nth-child(4)')?.textContent.toLowerCase() || '';
                const kelasRow = row.querySelector('td:nth-child(5)')?.textContent.toLowerCase().trim() || '';

                const cocokKeyword = keyword === '' || nisn.includes(keyword) || nama.includes(keyword);
                const cocokKelas = kelas === 'semua kelas' || kelasRow === kelas;

                row.style.display = (cocokKeyword && cocokKelas) ? '' : 'none';
            });
        }

        searchInput.addEventListener('input', filterTable);
        classFilter.addEventListener('change', filterTable);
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