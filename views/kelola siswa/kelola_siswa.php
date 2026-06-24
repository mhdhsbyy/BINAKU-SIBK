<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Siswa | SI Bimbingan Konseling</title>

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- GOOGLE FONT -->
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

        /* MAIN */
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

        /* CARD */
        .card {
            background: #ffffff;
            padding: 25px;
            border-radius: 18px;
            margin-top: 25px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        /* TOOLBAR */
        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 22px;
        }

        .toolbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 1;
        }

        .toolbar-right {
            display: flex;
            justify-content: flex-end;
        }

        /* SEARCH */
        .search-box {
            display: flex;
            align-items: center;
            gap: 10px;
            flex: 1;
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
            color: #111827;
        }

        .search-box input:focus {
            outline: none;
        }

        .search-box input::placeholder {
            color: #9ca3af;
        }

        /* FILTER */
        .class-filter {
            padding: 12px 14px;
            border-radius: 12px;
            background: #f3f4f6;
            border: 1px solid transparent;
            font-size: 14px;
            width: 200px;
            color: #374151;
            cursor: pointer;
            transition: .25s;
        }

        .class-filter:focus {
            outline: none;
            background: #ffffff;
            border-color: #003c8c;
            box-shadow: 0 0 0 3px rgba(0, 60, 140, .12);
        }

        /* BUTTON */
        .btn-primary {
            padding: 0;
            background: transparent;
            border: none;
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
            transform: translateY(-1px);
        }

        /* TABLE */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border-radius: 18px;
        }

        table {
            width: 100%;
            min-width: 800px;
            border-collapse: separate;
            border-spacing: 0;
            background: #ffffff;
            table-layout: auto;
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
            text-align: left;
        }

        table th:nth-child(1),
        table td:nth-child(1) {
            width: 1%;
            white-space: nowrap;
            text-align: center;
        }

        table th:nth-child(4),
        table td:nth-child(4),
        table th:nth-child(5),
        table td:nth-child(5) {
            width: 1%;
            white-space: nowrap;
        }

        table th:nth-child(8),
        table td:nth-child(8) {
            width: 1%;
            white-space: nowrap;
            text-align: center;
        }

        table th:not(:last-child),
        table td:not(:last-child) {
            border-right: 1px solid rgba(0, 0, 0, 0.08);
        }

        table th {
            font-weight: 600;
        }

        table tbody tr:not(:last-child) td {
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
        }

        table tbody tr:hover {
            background: #f8fafc;
        }

        /* AKSI */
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

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .toolbar {
                flex-direction: column;
                align-items: stretch;
            }

            .toolbar-left {
                width: 100%;
                flex-direction: column;
                align-items: stretch;
            }

            .class-filter {
                width: 100%;
            }

            .toolbar-right {
                justify-content: flex-start;
            }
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

        .badge-kelas {
            font-size: 12px;
            font-weight: 500;
            color: #374151;
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <?php
    $activePage = 'siswa';
    include '../layouts/sidebar.php';
    ?>

    <!-- CONTENT -->
    <div class="main">

        <div class="header-text">
            <h1>Kelola Siswa</h1>
            <div class="sub-text">Data lengkap siswa aktif</div>
        </div>

        <div class="card">

            <!-- FILTER BAR -->
            <div class="toolbar">
                <div class="toolbar-left">

                    <div class="search-box">
                        <i class="fa-solid fa-search"></i>
                        <input type="text" id="searchInput" placeholder="Cari nama siswa ...">
                    </div>

                    <select class="class-filter" id="classFilter">
                        <option>Semua Kelas</option>
                        <option>X - A </option>
                        <option>X - B </option>
                        <option>X - C </option>
                        <option>X - D </option>
                        <option>XI - A </option>
                        <option>XI - B </option>
                        <option>XI - C </option>
                        <option>XI - D </option>
                        <option>XII - A </option>
                        <option>XII - B </option>
                        <option>XII - C </option>
                    </select>
                </div>

                <div class="toolbar-right">
                    <button class="btn-primary">
                        <a class="btn-tambah" href="form_siswa.php"><i class="fa-solid fa-plus"></i> Tambah Siswa</a>
                    </button>
                </div>
            </div>

            <!-- TABLE -->
            <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NISN</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Jenis Kelamin</th>
                        <th>No. Telp Orang Tua</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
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

                    function kelasBadge($kelas)
                    {
                        $grade = strtoupper(trim($kelas));
                        if (strpos($grade, 'XII') === 0) {
                            $cls = 'badge-kelas-xii';
                        } elseif (strpos($grade, 'XI') === 0) {
                            $cls = 'badge-kelas-xi';
                        } else {
                            $cls = 'badge-kelas-x';
                        }
                        return '<span class="badge-kelas ' . $cls . '">' . htmlspecialchars($kelas) . '</span>';
                    }

                    function kelasBadgeClass($kelas)
                    {
                        $grade = strtoupper(trim($kelas));
                        if (strpos($grade, 'XII') === 0) return 'badge-kelas-xii';
                        if (strpos($grade, 'XI') === 0) return 'badge-kelas-xi';
                        return 'badge-kelas-x';
                    }

                    $i = $offset + 1;
                    foreach ($datas as $data) {

                    ?>
                        <tr>
                            <td><?= "$i" ?></td>
                            <td><?= "$data[nisn]" ?></td>
                            <td><?= "$data[nama]" ?></td>
                            <td><?= kelasBadge($data['kelas']) ?></td>
                            <td><?= "$data[jenis_kelamin]" ?></td>
                            <td><?= "$data[no_telp_ortu]" ?></td>
                            <td><?= "$data[alamat]" ?></td>
                            <td>
                                <a class="edit-link" href="<?= "form_siswa.php?id=$data[id_siswa]" ?>"> <i class="fa-solid fa-pen edit-btn"></i> </a>
                                <a class="delete-link" onclick="return confirm('Apakah anda yakin?')" href="<?= "../../controller/crud/delete.php?id=$data[id_siswa]" ?>"> <i class="fa-solid fa-trash delete-btn"></i> </a>
                            </td>
                        </tr>
                    <?php
                        $i++;
                    }
                    ?>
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
        </div>

    </div>

    <script>
        // ambil elemen input dan select filter
        const searchInput = document.querySelector('.search-box input');
        const classFilter = document.querySelector('.class-filter');

        // fungsi filter tabel
        function filterTable() {
            const keyword = searchInput.value.toLowerCase().trim();
            const kelas = classFilter.value.toLowerCase().trim();

            // ambil semua baris tbody
            const rows = document.querySelectorAll('table tbody tr');

            rows.forEach(row => {
                const nisn = row.querySelector('td:nth-child(2)')?.textContent.toLowerCase() || ''; // kolom NISN
                const nama = row.querySelector('td:nth-child(3)')?.textContent.toLowerCase() || ''; // kolom Nama
                const kelasRow = row.querySelector('td:nth-child(4)')?.textContent.toLowerCase() || ''; // kolom Kelas

                const cocokKeyword = keyword === '' || nisn.includes(keyword) || nama.includes(keyword);
                const cocokKelas = kelas === '' || kelas === 'semua kelas' || kelasRow === kelas;

                row.style.display = (cocokKeyword && cocokKelas) ? '' : 'none';
            });
        }

        // jalankan filter saat mengetik atau ganti kelas
        searchInput.addEventListener('input', filterTable);
        classFilter.addEventListener('change', filterTable);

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
                    document.body.classList.contains("sidebar-mini") ?
                    "yes" :
                    "no"
                );
            });

        });
    </script>
</body>

</html>