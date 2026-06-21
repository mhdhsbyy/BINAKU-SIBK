<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('location: ../../index.php');
    exit();
}

require_once '../../controller/poin_pelanggaran.php';

$poinPelanggaran = new PoinPelanggaran();

$limit = 10;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;

if ($page < 1) {
    $page = 1;
}

$offset = ($page - 1) * $limit;

$totalData = $poinPelanggaran->getTotalPoinPelanggaran();
$totalPage = ceil($totalData / $limit);

$datas = $poinPelanggaran->getPoinPelanggaranPagination($limit, $offset);

$activePage = 'poin_pelanggaran';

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
    <title>Poin Pelanggaran | SI Bimbingan Konseling</title>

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
            background: #f5f6fa;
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
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 22px;
        }

        .toolbar-left {
            flex: 1;
        }

        .toolbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #f3f4f6;
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid transparent;
            transition: .25s;
        }

        .search-box:focus-within {
            background: #ffffff;
            border-color: #4d4c4cff;
            box-shadow: 0 0 0 3px rgba(77, 76, 76, .12);
        }

        .search-box i {
            color: #6b7280;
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

        .btn-tambah,
        .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 18px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: .25s;
            white-space: nowrap;
        }

        .btn-tambah {
            background: #4d4c4cff;
            color: #ffffff;
        }

        .btn-tambah:hover {
            background: #000000;
        }

        .btn-secondary {
            background: #f3f4f6;
            color: #374151;
        }

        .btn-secondary:hover {
            background: #e5e7eb;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border-radius: 18px;
        }

        table {
            width: 100%;
            min-width: 1100px;
            border-collapse: collapse;
            background: #ffffff;
            overflow: hidden;
            text-align: center;
        }

        table thead {
            background: #4d4c4cff;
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

        .text-left {
            text-align: left;
        }

        .badge-poin {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 999px;
            background: #fee2e2;
            color: #b91c1c;
            font-size: 12px;
            font-weight: 700;
        }

        .badge-kelas {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 999px;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: 600;
        }

        td i {
            cursor: pointer;
            margin: 0 6px;
            font-size: 16px;
            transition: .2s;
        }

        .edit-btn {
            color: #2563eb;
        }

        .delete-btn {
            color: #ef4444;
        }

        .edit-btn:hover,
        .delete-btn:hover {
            transform: scale(1.15);
        }

        .empty-row {
            padding: 30px;
            color: #6b7280;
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
            background: #4d4c4cff;
            color: #ffffff;
        }

        @media (max-width: 1100px) {
            .toolbar {
                flex-direction: column;
                align-items: stretch;
            }

            .toolbar-right {
                flex-direction: column;
                align-items: stretch;
            }

            .btn-tambah,
            .btn-secondary {
                justify-content: center;
            }
        }
    </style>
</head>

<body>

<?php include '../layouts/sidebar.php'; ?>

<div class="main">

    <div class="header-text">
        <h1>Poin Pelanggaran</h1>
        <div class="sub-text">Data riwayat pelanggaran dan poin siswa</div>
    </div>

    <div class="card">

        <div class="toolbar">
            <div class="toolbar-left">
                <div class="search-box">
                    <i class="fa-solid fa-search"></i>
                    <input type="text" id="searchInput" placeholder="Cari siswa, kelas, pelanggaran, atau sanksi ...">
                </div>
            </div>

            <div class="toolbar-right">
                <a class="btn-secondary" href="master_pelanggaran.php">
                    <i class="fa-solid fa-list-check"></i> Tambah Jenis
                </a>

                <a class="btn-tambah" href="form_poin_pelanggaran.php">
                    <i class="fa-solid fa-plus"></i> Catat Pelanggaran
                </a>
            </div>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>NISN</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Pelanggaran</th>
                        <th>Poin</th>
                        <th>Sanksi</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (empty($datas)): ?>
                        <tr>
                            <td colspan="10" class="empty-row">Belum ada data poin pelanggaran.</td>
                        </tr>
                    <?php else: ?>
                        <?php $i = $offset + 1; ?>
                        <?php foreach ($datas as $data): ?>
                            <tr>
                                <td><?= $i ?></td>
                                <td><?= tanggalIndonesia($data['tanggal_pelanggaran']) ?></td>
                                <td><?= e($data['nisn']) ?></td>
                                <td class="text-left"><?= e($data['nama']) ?></td>
                                <td>
                                    <span class="badge-kelas"><?= e($data['kelas']) ?></span>
                                </td>
                                <td class="text-left"><?= e($data['nama_pelanggaran']) ?></td>
                                <td>
                                    <span class="badge-poin"><?= e($data['poin']) ?> Poin</span>
                                </td>
                                <td class="text-left"><?= e($data['sanksi']) ?></td>
                                <td class="text-left"><?= e($data['keterangan']) ?></td>
                                <td>
                                    <a href="form_poin_pelanggaran.php?id=<?= $data['id_poin'] ?>">
                                        <i class="fa-solid fa-pen edit-btn"></i>
                                    </a>

                                    <a onclick="return confirm('Apakah anda yakin ingin menghapus data poin pelanggaran ini?')"
                                       href="../../controller/crud/delete_poin_pelanggaran.php?id=<?= $data['id_poin'] ?>">
                                        <i class="fa-solid fa-trash delete-btn"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php $i++; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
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
                <a href="?page=<?= $p ?>" class="page-btn <?= $p == $page ? 'active' : '' ?>">
                    <?= $p ?>
                </a>
            <?php endfor; ?>

            <?php if ($page < $totalPage): ?>
                <a href="?page=<?= $page + 1 ?>" class="page-btn">
                    Next <i class="fa-solid fa-chevron-right"></i>
                </a>
            <?php endif; ?>
        </div>

    </div>

</div>

<script>
    const searchInput = document.getElementById('searchInput');

    searchInput.addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();
        const rows = document.querySelectorAll('table tbody tr');

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(keyword) ? '' : 'none';
        });
    });

    document.addEventListener("DOMContentLoaded", function () {
        const btn = document.getElementById("sidebarCollapseBtn");

        if (!btn) return;

        if (localStorage.getItem("sidebarMini") === "yes") {
            document.body.classList.add("sidebar-mini");
        }

        btn.addEventListener("click", function () {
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