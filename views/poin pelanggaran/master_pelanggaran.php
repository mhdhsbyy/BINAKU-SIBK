<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('location: ../../index.php');
    exit();
}

require_once '../../controller/pelanggaran.php';

$pelanggaran = new Pelanggaran();

$limit = 10;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;

if ($page < 1) {
    $page = 1;
}

$offset = ($page - 1) * $limit;

$totalData = $pelanggaran->getTotalPelanggaran();
$totalPage = ceil($totalData / $limit);

$datas = $pelanggaran->getPelanggaranPagination($limit, $offset);
$activePage = 'pelanggaran';

function e($value)
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kelola Pelanggaran | SI Bimbingan Konseling</title>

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
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 22px;
        }

        .toolbar-left {
            flex: 1;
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
            border-color: #003c8c;
            box-shadow: 0 0 0 3px rgba(0, 60, 140, .12);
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

        .btn-tambah {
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

        .btn-tambah:hover {
            background: linear-gradient(135deg, #002856, #005a4a);
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border-radius: 18px;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: #ffffff;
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

        table th:not(:last-child),
        table td:not(:last-child) {
            border-right: 1px solid rgba(0, 0, 0, 0.08);
        }

        table tbody tr:not(:last-child) td {
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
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
            background: #003c8c;
            color: #ffffff;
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
    </style>
</head>

<body>

    <?php include '../layouts/sidebar.php'; ?>

    <div class="main">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">

            <div class="header-text">
                <h1>Data Jenis Pelanggaran</h1>
                <div class="sub-text">
                    Master jenis pelanggaran, poin, dan sanksi siswa
                </div>
            </div>

            <div class="page-actions">
                <a href="poin_pelanggaran.php" class="btn-back">
                    <i class="fa-solid fa-arrow-left"></i>
                    Kembali
                </a>
            </div>

        </div>

        <div class="card">
            <div class="toolbar">
                <div class="toolbar-left">
                    <div class="search-box">
                        <i class="fa-solid fa-search"></i>
                        <input type="text" id="searchInput" placeholder="Cari nama pelanggaran atau sanksi ...">
                    </div>
                </div>

                <div class="toolbar-right">
                    <a class="btn-tambah" href="form_pelanggaran.php">
                        <i class="fa-solid fa-plus"></i> Tambah Jenis Pelanggaran
                    </a>
                </div>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pelanggaran</th>
                            <th>Poin</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (empty($datas)): ?>
                            <tr>
                                <td colspan="4" class="empty-row">Belum ada data pelanggaran.</td>
                            </tr>
                        <?php else: ?>
                            <?php $i = $offset + 1; ?>
                            <?php foreach ($datas as $data): ?>
                                <tr>
                                    <td><?= $i ?></td>
                                    <td class="text-left"><?= e($data['nama_pelanggaran']) ?></td>
                                    <td>
                                        <span class="badge-poin"><?= e($data['poin']) ?> Poin</span>
                                    </td>
                                    <td>
                                        <a href="form_pelanggaran.php?id=<?= $data['id_pelanggaran'] ?>">
                                            <i class="fa-solid fa-pen edit-btn"></i>
                                        </a>

                                        <a onclick="return confirm('Apakah anda yakin ingin menghapus data pelanggaran ini?')"
                                            href="../../controller/crud/delete_pelanggaran.php?id=<?= $data['id_pelanggaran'] ?>">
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

        searchInput.addEventListener('input', function() {
            const keyword = this.value.toLowerCase().trim();
            const rows = document.querySelectorAll('table tbody tr');

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(keyword) ? '' : 'none';
            });
        });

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