<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('location: ../../index.php');
    exit();
}

require_once '../../controller/konseling.php';

$konseling = new Konseling();
$limit = 10;

$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;

if ($page < 1) {
    $page = 1;
}

$offset = ($page - 1) * $limit;

$totalData = $konseling->getTotalKonseling();
$totalPage = ceil($totalData / $limit);

$datas = $konseling->getKonselingPagination($limit, $offset);

$activePage = 'konseling';

function e($value)
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function tanggalIndonesia($tanggal)
{
    $bulan = [
        1 => 'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    ];

    $pecah = explode('-', $tanggal);

    return $pecah[2] . ' ' .
        $bulan[(int)$pecah[1]] . ' ' .
        $pecah[0];
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konseling Siswa | SI Bimbingan Konseling</title>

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
            background: #4d4c4cff;
            color: #ffffff;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: .25s;
        }

        .btn-tambah:hover {
            background: #000000;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border-radius: 18px;
        }

        table {
            width: 100%;
            min-width: 900px;
            border-collapse: separate;
            border-spacing: 0;
            background: #ffffff;
            table-layout: fixed;
        }

        table thead {
            background: #4d4c4cff;
            color: #ffffff;
        }

        table th {
            padding: 14px 12px;
            font-size: 13px;
            font-weight: 600;
            text-align: center;
            vertical-align: middle;
            white-space: nowrap;
        }

        table th:not(:last-child),
        table td:not(:last-child) {
            border-right: 1px solid rgba(0, 0, 0, 0.08);
        }

        table td {
            padding: 14px 12px;
            font-size: 13px;
            vertical-align: middle;
            text-align: center;
            color: #374151;
        }

        table th:nth-child(1),
        table td:nth-child(1) {
            width: 55px;
        }

        table th:nth-child(2),
        table td:nth-child(2) {
            width: 120px;
        }

        table th:nth-child(3),
        table td:nth-child(3) {
            width: 95px;
        }

        table th:nth-child(4),
        table td:nth-child(4) {
            width: 230px;
        }

        table td:nth-child(4) {
            text-align: left;
        }

        table th:nth-child(5),
        table td:nth-child(5) {
            width: 220px;
        }

        table td:nth-child(5) {
            text-align: left;
        }

        table th:nth-child(6),
        table td:nth-child(6) {
            width: 140px;
        }

        table td:nth-child(6) {
            text-align: center;
            white-space: nowrap;
        }

        table td:nth-child(6) a,
        table td:nth-child(6) button {
            vertical-align: middle;
        }

        table td:nth-child(6) i,
        table td:nth-child(6) button {
            margin: 0 4px;
        }

        table tbody tr:not(:last-child) td {
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
        }

        table tbody tr:hover {
            background: #f8fafc;
        }

        .td-limit {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .peserta-list {
            margin: 0;
            padding-left: 18px;
        }

        .peserta-list li {
            margin-bottom: 5px;
            line-height: 1.5;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        td i {
            cursor: pointer;
            margin: 0 5px;
            font-size: 15px;
            transition: .2s;
        }

        .badge-individu {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .badge-kelompok {
            background: #dcfce7;
            color: #15803d;
        }

        .detail-btn {
            background: none;
            border: none;
            cursor: pointer;
            color: #6b7280;
            font-size: 16px;
            padding: 0;
            transition: .2s;
        }

        .detail-btn:hover {
            color: #111827;
            transform: scale(1.15);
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
        /* MODAL */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 999;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-content {
            background: #ffffff;
            border-radius: 18px;
            padding: 30px;
            max-width: 600px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            animation: modalFade .25s ease;
        }

        @keyframes modalFade {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .modal-header h2 {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 22px;
            cursor: pointer;
            color: #6b7280;
            padding: 4px 8px;
            border-radius: 8px;
            transition: .2s;
        }

        .modal-close:hover {
            background: #f3f4f6;
            color: #111827;
        }

        .modal-field {
            margin-bottom: 18px;
        }

        .modal-field .label {
            font-size: 12px;
            font-weight: 700;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: 6px;
        }

        .modal-field .value {
            font-size: 14px;
            color: #111827;
            line-height: 1.7;
        }

        .modal-field .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }

        .modal-peserta-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .modal-peserta-item {
            background: #111827;
            color: #fff;
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 13px;
        }
    </style>
</head>

<body>

    <?php include '../layouts/sidebar.php'; ?>

    <div class="main">
        <div class="header-text">
            <h1>Konseling Siswa</h1>
            <div class="sub-text">Data riwayat konseling individu dan kelompok</div>
        </div>

        <div class="card">
            <div class="toolbar">
                <div class="toolbar-left">
                    <div class="search-box">
                        <i class="fa-solid fa-search"></i>
                        <input type="text" id="searchInput" placeholder="Cari peserta, jenis, atau kasus ...">
                    </div>
                </div>

                <div class="toolbar-right">
                    <a class="btn-tambah" href="pilih_siswa_konseling.php">
                        <i class="fa-solid fa-plus"></i> Tambah Konseling
                    </a>
                </div>
            </div>

            <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Jenis</th>
                                <th>Peserta</th>
                                <th>Kasus</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                    <tbody>
                        <?php if (empty($datas)): ?>
                            <tr>
                                <td colspan="6" class="empty-row">Belum ada data konseling.</td>
                            </tr>
                        <?php else: ?>
                            <?php
                            $i = $offset + 1;
                            foreach ($datas as $data):
                                $peserta = $konseling->getSiswaByKonselingId($data['id_konseling']);

                                $namaPesertaHtml = '<ul class="peserta-list">';

                                foreach ($peserta as $p) {
                                    $namaPesertaHtml .= '
                                        <li>' . htmlspecialchars($p['nama']) . '</li>
                                    ';
                                }

                                $namaPesertaHtml .= '</ul>';

                                $daftarPeserta = [];
                                foreach ($peserta as $p) {
                                    $daftarPeserta[] = $p['nama'] . ' (' . $p['kelas'] . ')';
                                }

                                $badgeClass = $data['jenis_konseling'] === 'kelompok' ? 'badge-kelompok' : 'badge-individu';
                            ?>
                                <tr>
                                    <td><?= $i ?></td>
                                    <td>
                                        <?= tanggalIndonesia($data['tanggal_konseling']) ?>
                                    </td>
                                    <td>
                                        <span class="badge <?= $badgeClass ?>">
                                            <?= ucfirst(e($data['jenis_konseling'])) ?>
                                        </span>
                                    </td>
                                    <td class="text-left">
                                        <?= $namaPesertaHtml ?>
                                    </td>
                                    <td class="text-left td-limit"><?= e($data['kasus']) ?></td>
                                    <td>
                                        <button class="detail-btn"
                                            data-id="<?= $data['id_konseling'] ?>"
                                            data-tanggal="<?= tanggalIndonesia($data['tanggal_konseling']) ?>"
                                            data-jenis="<?= e($data['jenis_konseling']) ?>"
                                            data-peserta='<?= htmlspecialchars(json_encode($daftarPeserta), ENT_QUOTES) ?>'
                                            data-kasus="<?= e($data['kasus']) ?>"
                                            data-teknik="<?= e($data['teknik_yang_digunakan']) ?>"
                                            data-hasil="<?= e($data['hasil_kesimpulan']) ?>"
                                            data-rencana="<?= e($data['rencana_tindak_lanjut']) ?>">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>

                                        <a href="form_konseling.php?id=<?= $data['id_konseling'] ?>">
                                            <i class="fa-solid fa-pen edit-btn"></i>
                                        </a>

                                        <a onclick="return confirm('Apakah anda yakin ingin menghapus data konseling ini?')"
                                            href="../../controller/crud/delete_konseling.php?id=<?= $data['id_konseling'] ?>">
                                            <i class="fa-solid fa-trash delete-btn"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php
                                $i++;
                            endforeach;
                            ?>
                        <?php endif; ?>
                    </tbody>
                </table>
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
    </div>

    <!-- MODAL DETAIL -->
    <div class="modal-overlay" id="detailModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Detail Konseling</h2>
                <button class="modal-close" id="modalClose">&times;</button>
            </div>
            <div id="modalBody"></div>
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
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const modal = document.getElementById('detailModal');
            const modalBody = document.getElementById('modalBody');
            const modalClose = document.getElementById('modalClose');

            document.querySelectorAll('.detail-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const peserta = JSON.parse(this.dataset.peserta);
                    const jenis = this.dataset.jenis;
                    const badgeClass = jenis === 'kelompok' ? 'badge-kelompok' : 'badge-individu';

                    let pesertaHtml = '';
                    peserta.forEach(p => {
                        pesertaHtml += '<span class="modal-peserta-item">' + p + '</span>';
                    });

                    modalBody.innerHTML = `
                        <div class="modal-field">
                            <div class="label">Tanggal Konseling</div>
                            <div class="value">${this.dataset.tanggal}</div>
                        </div>
                        <div class="modal-field">
                            <div class="label">Jenis Konseling</div>
                            <div class="value"><span class="badge ${badgeClass}">${jenis.charAt(0).toUpperCase() + jenis.slice(1)}</span></div>
                        </div>
                        <div class="modal-field">
                            <div class="label">Peserta</div>
                            <div class="modal-peserta-list">${pesertaHtml}</div>
                        </div>
                        <div class="modal-field">
                            <div class="label">Kasus</div>
                            <div class="value">${this.dataset.kasus || '-'}</div>
                        </div>
                        <div class="modal-field">
                            <div class="label">Teknik yang Digunakan</div>
                            <div class="value">${this.dataset.teknik || '-'}</div>
                        </div>
                        <div class="modal-field">
                            <div class="label">Hasil / Kesimpulan</div>
                            <div class="value">${this.dataset.hasil || '-'}</div>
                        </div>
                        <div class="modal-field">
                            <div class="label">Rencana Tindak Lanjut</div>
                            <div class="value">${this.dataset.rencana || '-'}</div>
                        </div>
                    `;

                    modal.classList.add('active');
                });
            });

            modalClose.addEventListener('click', function() {
                modal.classList.remove('active');
            });

            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    modal.classList.remove('active');
                }
            });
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